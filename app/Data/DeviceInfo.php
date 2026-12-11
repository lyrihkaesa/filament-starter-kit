<?php

declare(strict_types=1);

namespace App\Data;

use DeviceDetector\DeviceDetector;

/**
 * Represents a unified active device entry, abstracting over
 * both a web browser session (from the `sessions` table)
 * and a mobile/desktop API token (from `personal_access_tokens`).
 */
final readonly class DeviceInfo
{
    /**
     * @param  'web_session'|'mobile_app'|'desktop_app'|'api_client'  $type
     */
    public function __construct(
        /** Prefixed identifier: "session:{id}" or "token:{id}", used to route revocation to the right table. */
        public string $deviceId,
        /** The device category, used to render the appropriate icon in the UI. */
        public string $type,
        /** Human-readable device label, e.g. "Safari on iOS" or "mobile:Android:SM-G998B". */
        public string $label,
        public string $ipAddress,
        public string $lastActiveAt,
        public bool $isCurrentDevice,
    ) {}

    /**
     * Parse a User-Agent string using DeviceDetector and return a normalized type and label.
     *
     * @return array{type: 'web_session'|'mobile_app'|'desktop_app'|'api_client', label: string}
     */
    public static function parseUserAgent(string $userAgent): array
    {
        if ($userAgent === '') {
            return ['type' => 'api_client', 'label' => 'Unknown Device'];
        }

        $detector = new DeviceDetector($userAgent);
        $detector->parse();

        $client = $detector->getClient();
        $os = $detector->getOs();

        $clientName = is_array($client) && is_string($client['name'] ?? null) ? $client['name'] : 'Unknown';
        $osName = is_array($os) && is_string($os['name'] ?? null) ? $os['name'] : 'Unknown';

        if ($detector->isBot()) {
            return ['type' => 'api_client', 'label' => $clientName];
        }

        if ($detector->isMobile()) {
            return ['type' => 'mobile_app', 'label' => sprintf('%s on %s', $clientName, $osName)];
        }

        // DeviceDetector identifies browser-based clients; non-browser clients are API clients.
        $clientType = is_array($client) && is_string($client['type'] ?? null) ? $client['type'] : '';

        if (in_array($clientType, ['browser', ''], true)) {
            return ['type' => 'web_session', 'label' => sprintf('%s on %s', $clientName, $osName)];
        }

        return ['type' => 'api_client', 'label' => sprintf('%s on %s', $clientName, $osName)];
    }
}
