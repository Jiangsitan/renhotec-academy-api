<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SSO 客户端服务
 *
 * 与集团 SSO 中心平台通信
 */
class SsoClientService
{
    private const ENDPOINT_VALIDATE_CODE = '/api/sso/auth/validate-code';

    private const ENDPOINT_VALIDATE_TOKEN = '/api/sso/token/validate';

    private const ENDPOINT_REFRESH = '/api/sso/refresh';

    private const ENDPOINT_SYNC_USER = '/api/sso/user/sync';

    private const ENDPOINT_LOGOUT = '/api/sso/logout';

    private const ENDPOINT_ADMIN_LOGOUT = '/admin/logout';

    private const ENDPOINT_ADMIN_AUTHORIZE = '/admin/authorize';

    private readonly string $ssoUrl;

    private readonly string $clientId;

    private readonly string $clientSecret;

    private readonly int $timeout;

    public function __construct()
    {
        // 值统一来自 config（config 内部负责读取 env），不再在业务代码中兜底 env
        $this->ssoUrl = (string) config('sso-client.sso_url', '');
        $this->clientId = (string) config('sso-client.client_id', '');
        $this->clientSecret = (string) config('sso-client.client_secret', '');
        $this->timeout = (int) config('sso-client.api_timeout', 30);
    }

    /**
     * 提取 SSO 响应中的业务数据；非成功响应返回 null。
     */
    private function payload(Response $response): ?array
    {
        $data = $response->successful() ? $response->json() : null;

        return match (true) {
            ($data['success'] ?? false) === true => $data['data'] ?? null,
            default => null,
        };
    }

    /**
     * 校验授权码并获取用户信息
     *
     * @param  string  $code  授权码（从URL参数获取）
     * @return array|null 成功返回用户信息数组，失败返回 null
     */
    public function validateAuthCode(string $code): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->ssoUrl}".self::ENDPOINT_VALIDATE_CODE, [
                    'code' => $code,
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                ]);

            $payload = $this->payload($response);
            if ($payload !== null) {
                return $payload;
            }

            Log::error('SSO授权码校验失败', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('SSO授权码校验异常', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * 验证 Access Token
     */
    public function validateToken(string $token): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->ssoUrl}".self::ENDPOINT_VALIDATE_TOKEN, [
                    'token' => $token,
                ]);

            return $this->payload($response);
        } catch (\Exception $e) {
            Log::error('SSO验证Token异常', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * 刷新 Access Token
     */
    public function refreshToken(string $refreshToken): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->ssoUrl}".self::ENDPOINT_REFRESH, [
                    'refresh_token' => $refreshToken,
                    'app_code' => $this->clientId,
                ]);

            return $this->payload($response);
        } catch (\Exception $e) {
            Log::error('SSO刷新Token异常', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * 同步单个用户到 SSO 中心平台
     *
     * @param  array  $userData  用户数据，至少包含 sso_uid、email、name、active
     */
    public function syncUser(array $userData): bool
    {
        try {
            $payload = array_merge([
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ], $userData);

            $response = Http::timeout($this->timeout)
                ->post("{$this->ssoUrl}".self::ENDPOINT_SYNC_USER, $payload);

            return ($response->successful() ? $response->json() : null)['success'] ?? false;

            Log::error('SSO用户同步失败', [
                'sso_uid' => $userData['sso_uid'] ?? null,
                'email' => $userData['email'] ?? null,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('SSO用户同步异常', [
                'sso_uid' => $userData['sso_uid'] ?? null,
                'email' => $userData['email'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * 登出（撤销Token）
     */
    public function logout(string $token): bool
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->post("{$this->ssoUrl}".self::ENDPOINT_LOGOUT);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('SSO登出异常', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * 生成SSO登出URL
     *
     * @param  string|null  $redirectUri  登出后跳转地址
     */
    public function getLogoutUrl(?string $redirectUri = null): string
    {
        $url = "{$this->ssoUrl}".self::ENDPOINT_ADMIN_LOGOUT;

        if ($redirectUri) {
            $url .= '?'.http_build_query(['redirect' => $redirectUri]);
        }

        return $url;
    }

    /**
     * 生成SSO授权跳转URL
     *
     * @param  string|null  $redirectUri  授权后回调地址
     */
    public function getAuthorizeUrl(?string $redirectUri = null): string
    {
        $params = [
            'client_id' => $this->clientId,
        ];

        if ($redirectUri) {
            $params['redirect_uri'] = $redirectUri;
        }

        return "{$this->ssoUrl}".self::ENDPOINT_ADMIN_AUTHORIZE.'?'.http_build_query($params);
    }

    /**
     * 获取客户端ID
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }

    /**
     * 获取SSO中心平台地址
     */
    public function getSsoUrl(): string
    {
        return $this->ssoUrl;
    }
}
