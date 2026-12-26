<?php

declare(strict_types=1);

namespace App\Services\MonitoringServices\BusinessClass;

use App\Models\Monitoring\MonitoringDatabase;
use App\Models\Monitoring\MonitoringDomain;
use App\Models\Monitoring\MonitoringServer;
use App\Models\Monitoring\MonitoringTrafficEndpoint;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class MonitoringDomainService extends BaseBusinessService
{
    /**
     * Mengambil daftar domain aktif untuk context selector.
     */
    public function get_filters(): array
    {
        $domains = Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('monitoring_domains')
            ? MonitoringDomain::where('is_active', true)->orderBy('fqdn')->get()
            : collect();

        return ResponseContract::success_ok('Filter domain monitoring dimuat.', [
            'domains' => $domains,
        ]);
    }

    /**
     * Mengambil daftar domain (withTrashed) beserta metrik SSL & status node.
     */
    public function get_data(): array
    {
        if (! Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('monitoring_domains')) {
            return ResponseContract::bad_request('Tabel monitoring_domains belum tersedia di database. Jalankan SQL DDL 07_monitoring terlebih dahulu.');
        }

        $domainSlug = trim((string) $this->getPayloadValue('domain_slug', 'all'));
        $search = trim((string) $this->getPayloadValue('search', ''));

        $domains = MonitoringDomain::query()
            ->withCount(['servers', 'databases', 'trafficEndpoints'])
            ->when($domainSlug !== '' && $domainSlug !== 'all', fn ($q) => $q->where('slug', $domainSlug))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('fqdn', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('app_label', 'like', "%{$search}%")
                        ->orWhere('source_project_code', 'like', "%{$search}%");
                });
            })
            ->orderBy('fqdn')
            ->get();

        $validSsl = $domains->where('ssl_status', 'valid')->count();
        $expiringSsl = $domains->where('ssl_status', 'expiring')->count();
        $expiredSsl = $domains->filter(fn (MonitoringDomain $d) => ! in_array($d->ssl_status, ['valid', 'expiring'], true))->count();

        $onlineCount = $domains->where('node_status', 'online')->count();
        $degradedCount = $domains->where('node_status', 'degraded')->count();
        $offlineCount = $domains->filter(fn (MonitoringDomain $d) => ! in_array($d->node_status, ['online', 'degraded'], true))->count();

        $minDaysLeft = $domains->filter(fn (MonitoringDomain $d) => $d->ssl_expires_at !== null)
            ->map(fn (MonitoringDomain $d) => max(0, (int) now()->diffInDays($d->ssl_expires_at, false)))
            ->min() ?? 0;

        $hasWhoisCols = Schema::connection('pqsql-dbsdnprojectmanagement')->hasColumn('monitoring_domains', 'whois_expires_at');
        $nearestDomainDaysLeft = $hasWhoisCols
            ? ($domains->filter(fn (MonitoringDomain $d) => $d->whois_expires_at !== null)
                ->map(fn (MonitoringDomain $d) => max(0, (int) now()->diffInDays($d->whois_expires_at, false)))
                ->min() ?? 0)
            : 0;

        $avgLatencyMs = $domains->count() > 0 ? (int) round((float) $domains->avg('latency_ms')) : 0;
        $wafEnabledCount = $domains->where('waf_enabled', true)->count();

        $latencyByDomain = $domains
            ->sortByDesc('latency_ms')
            ->take(10)
            ->values()
            ->map(fn (MonitoringDomain $d) => [
                'label' => $d->fqdn,
                'latency_ms' => (int) $d->latency_ms,
                'node_status' => (string) $d->node_status,
            ]);

        return ResponseContract::success_ok('Data domain monitoring dimuat.', [
            'domains' => $domains,
            'metrics' => [
                'totalDomains' => $domains->count(),
                'validSslCount' => $validSsl,
                'expiringSslCount' => $expiringSsl,
                'expiredSslCount' => $expiredSsl,
                'minSslDaysLeft' => $minDaysLeft,
                'nearestDomainExpiryDays' => $nearestDomainDaysLeft,
                'onlineCount' => $onlineCount,
                'degradedCount' => $degradedCount,
                'offlineCount' => $offlineCount,
                'avgLatencyMs' => $avgLatencyMs,
                'wafEnabledCount' => $wafEnabledCount,
            ],
            'charts' => [
                'latencyByDomain' => $latencyByDomain,
                'sslStatusBreakdown' => [
                    ['label' => 'Valid', 'total' => $validSsl],
                    ['label' => 'Expiring', 'total' => $expiringSsl],
                    ['label' => 'Expired / Invalid', 'total' => $expiredSsl],
                ],
                'nodeStatusBreakdown' => [
                    ['label' => 'Online', 'total' => $onlineCount],
                    ['label' => 'Degraded', 'total' => $degradedCount],
                    ['label' => 'Offline', 'total' => $offlineCount],
                ],
            ],
        ]);
    }

    /**
     * Menambahkan domain monitoring baru.
     */
    public function store(): array
    {
        $fqdn = strtolower(trim((string) $this->getPayloadValue('fqdn', '')));
        $slug = Str::slug((string) ($this->getPayloadValue('slug') ?: $fqdn));

        if ($fqdn === '' || $slug === '') {
            return ResponseContract::bad_request('FQDN dan Slug domain wajib diisi.');
        }

        if (MonitoringDomain::where('slug', $slug)->orWhere('fqdn', $fqdn)->exists()) {
            return ResponseContract::bad_request("Domain '{$fqdn}' atau slug '{$slug}' sudah terdaftar.");
        }

        $expiresAt = $this->getPayloadValue('ssl_expires_at')
            ? Carbon::parse((string) $this->getPayloadValue('ssl_expires_at'))
            : now()->addDays(90);

        $domain = MonitoringDomain::create([
            'source_project_code' => trim((string) $this->getPayloadValue('source_project_code', '')) ?: null,
            'source_project_title' => trim((string) $this->getPayloadValue('source_project_title', '')) ?: null,
            'slug' => $slug,
            'fqdn' => $fqdn,
            'app_label' => trim((string) $this->getPayloadValue('app_label', '')),
            'environment' => trim((string) $this->getPayloadValue('environment', 'Production')),
            'gateway_type' => trim((string) $this->getPayloadValue('gateway_type', 'Nginx Ingress')),
            'waf_enabled' => (bool) $this->getPayloadValue('waf_enabled', true),
            'tls_version' => trim((string) $this->getPayloadValue('tls_version', 'TLS 1.3')),
            'ssl_issuer' => trim((string) $this->getPayloadValue('ssl_issuer', "Let's Encrypt R3")),
            'ssl_expires_at' => $expiresAt->toDateString(),
            'ssl_status' => $this->computeSslStatus($expiresAt),
            'latency_ms' => (int) $this->getPayloadValue('latency_ms', 25),
            'requests_per_day' => (int) $this->getPayloadValue('requests_per_day', 0),
            'node_status' => trim((string) $this->getPayloadValue('node_status', 'online')),
            'last_ping_at' => now(),
            'is_active' => (bool) $this->getPayloadValue('is_active', true),
        ]);

        return ResponseContract::created("Domain '{$domain->fqdn}' berhasil ditambahkan.", $domain);
    }

    /**
     * Memperbarui konfigurasi domain monitoring.
     */
    public function update(): array
    {
        $domain = MonitoringDomain::find((int) $this->getPayloadValue('id'));
        if (! $domain) {
            return ResponseContract::not_found('Domain monitoring tidak ditemukan.');
        }

        $fqdn = strtolower(trim((string) $this->getPayloadValue('fqdn', $domain->fqdn)));
        $expiresAt = $this->getPayloadValue('ssl_expires_at')
            ? Carbon::parse((string) $this->getPayloadValue('ssl_expires_at'))
            : $domain->ssl_expires_at;

        $domain->update([
            'source_project_code' => trim((string) $this->getPayloadValue('source_project_code', (string) $domain->source_project_code)) ?: null,
            'fqdn' => $fqdn,
            'app_label' => trim((string) $this->getPayloadValue('app_label', (string) $domain->app_label)),
            'environment' => trim((string) $this->getPayloadValue('environment', $domain->environment)),
            'gateway_type' => trim((string) $this->getPayloadValue('gateway_type', (string) $domain->gateway_type)),
            'waf_enabled' => (bool) $this->getPayloadValue('waf_enabled', $domain->waf_enabled),
            'tls_version' => trim((string) $this->getPayloadValue('tls_version', $domain->tls_version)),
            'ssl_issuer' => trim((string) $this->getPayloadValue('ssl_issuer', (string) $domain->ssl_issuer)),
            'ssl_expires_at' => $expiresAt?->toDateString(),
            'ssl_status' => $expiresAt ? $this->computeSslStatus($expiresAt) : $domain->ssl_status,
            'node_status' => trim((string) $this->getPayloadValue('node_status', $domain->node_status)),
            'is_active' => (bool) $this->getPayloadValue('is_active', $domain->is_active),
        ]);

        return ResponseContract::success_ok("Domain '{$domain->fqdn}' berhasil diperbarui.", $domain);
    }

    /**
     * Mengambil ringkasan dampak / resiko penghapusan domain terhadap child resource aktif.
     */
    public function get_delete_impact(): array
    {
        $domainId = (int) $this->getPayloadValue('id');
        $domain = MonitoringDomain::find($domainId);

        if (! $domain) {
            return ResponseContract::not_found('Domain monitoring tidak ditemukan.');
        }

        return ResponseContract::success_ok('Analisis dampak hapus domain dimuat.', [
            'domain' => [
                'id' => $domain->id,
                'fqdn' => $domain->fqdn,
                'app_label' => $domain->app_label,
                'source_project_code' => $domain->source_project_code,
            ],
            'impact' => [
                'servers' => MonitoringServer::where('domain_id', $domainId)->count(),
                'databases' => MonitoringDatabase::where('domain_id', $domainId)->count(),
                'traffic_endpoints' => MonitoringTrafficEndpoint::where('domain_id', $domainId)->count(),
            ],
        ]);
    }

    /**
     * Menghapus domain monitoring (Soft Delete + Cascade ke child resource).
     */
    public function destroy(): array
    {
        $domain = MonitoringDomain::find((int) $this->getPayloadValue('id'));
        if (! $domain) {
            return ResponseContract::not_found('Domain monitoring tidak ditemukan.');
        }

        $domain->delete();

        return ResponseContract::success_ok("Domain '{$domain->fqdn}' berhasil dihapus.");
    }

    /**
     * Memulihkan domain monitoring yang terkena Soft Delete.
     */
    public function restore(): array
    {
        $domain = MonitoringDomain::onlyTrashed()->find((int) $this->getPayloadValue('id'));
        if (! $domain) {
            return ResponseContract::not_found('Data domain terhapus tidak ditemukan.');
        }

        $domain->restore();

        return ResponseContract::success_ok("Domain '{$domain->fqdn}' berhasil dipulihkan.", $domain);
    }

    /**
     * Menjalankan live ping check pada domain dan memperbarui latency + last_ping_at.
     */
    public function ping(): array
    {
        $domain = MonitoringDomain::find((int) $this->getPayloadValue('id'));
        if (! $domain) {
            return ResponseContract::not_found('Domain monitoring tidak ditemukan.');
        }

        $start = microtime(true);
        $reachable = false;
        $errno = 0;
        $errstr = '';

        $conn = @fsockopen($domain->fqdn, 443, $errno, $errstr, 1.5);
        if (! $conn) {
            $conn = @fsockopen($domain->fqdn, 80, $errno, $errstr, 1.5);
        }

        if ($conn) {
            fclose($conn);
            $reachable = true;
        }

        $elapsedMs = max(1, (int) round((microtime(true) - $start) * 1000));
        $now = now();

        $domain->update([
            'latency_ms' => $elapsedMs,
            'node_status' => $reachable ? 'online' : 'offline',
            'last_ping_at' => $now,
        ]);

        if ($reachable) {
            return ResponseContract::success_ok("Ping {$domain->fqdn} berhasil ({$elapsedMs} ms).", $domain);
        }

        $netErr = trim($errstr) !== '' ? "{$errstr} (code {$errno})" : 'Host tidak terjangkau / DNS timeout';

        return ResponseContract::bad_request(
            "Gagal terhubung ke jaringan {$domain->fqdn}: {$netErr}. Status diperbarui ke offline.",
            'NETWORK_UNREACHABLE'
        );
    }

    /**
     * Memindai ulang status SSL seluruh domain aktif berdasarkan tanggal kedaluwarsa.
     */
    public function scan_ssl(): array
    {
        $domains = MonitoringDomain::where('is_active', true)->get();
        $updated = 0;

        foreach ($domains as $domain) {
            if ($domain->ssl_expires_at) {
                $status = $this->computeSslStatus($domain->ssl_expires_at);
                $domain->update(['ssl_status' => $status]);
                $updated++;
            }
        }

        return ResponseContract::success_ok("Pemindaian SSL selesai untuk {$updated} domain aktif.");
    }

    private function computeSslStatus(Carbon $expiresAt): string
    {
        $days = (int) now()->diffInDays($expiresAt, false);
        if ($days < 0) {
            return 'expired';
        }
        if ($days <= 30) {
            return 'expiring';
        }

        return 'valid';
    }

    /**
     * Mengambil informasi WHOIS/RDAP domain dari Registry resmi dan menyimpan snapshot ke database.
     */
    public function whois_lookup(): array
    {
        $domain = MonitoringDomain::find((int) $this->getPayloadValue('id'));
        if (! $domain) {
            return ResponseContract::not_found('Domain monitoring tidak ditemukan.');
        }

        $rootDomain = $this->extractRootDomain($domain->fqdn);
        if ($rootDomain === '') {
            return ResponseContract::bad_request("FQDN '{$domain->fqdn}' tidak valid untuk query WHOIS.");
        }

        $whoisData = $this->fetchRdap($rootDomain) ?? $this->fetchWhoisPort43($rootDomain);
        if ($whoisData === null) {
            return ResponseContract::bad_request(
                "Gagal mengambil data WHOIS/RDAP untuk '{$rootDomain}'. Pastikan akses internet/RDAP atau port 43 tersedia.",
                'WHOIS_UNREACHABLE'
            );
        }

        $whoisData['whois_synced_at'] = now();

        $schema = Schema::connection('pqsql-dbsdnprojectmanagement');
        $persisted = false;
        if ($schema->hasColumn('monitoring_domains', 'whois_synced_at')) {
            $domain->update($whoisData);
            $persisted = true;
        }

        $displayData = array_merge($whoisData, [
            'whois_created_at_fmt' => $this->formatWhoisDate($whoisData['whois_created_at'] ?? null),
            'whois_updated_at_fmt' => $this->formatWhoisDate($whoisData['whois_updated_at'] ?? null),
            'whois_expires_at_fmt' => $this->formatWhoisDate($whoisData['whois_expires_at'] ?? null),
            'whois_synced_at_fmt' => now()->format('d M Y H:i:s'),
            'persisted' => $persisted,
        ]);

        $msg = $persisted
            ? "WHOIS {$rootDomain} berhasil diperbarui ({$displayData['whois_registrar']})."
            : "WHOIS {$rootDomain} berhasil diambil (jalankan DDL whois_* pada monitoring_domains untuk menyimpan snapshot).";

        return ResponseContract::success_ok($msg, ['whois' => $displayData, 'domain' => $domain->fresh()]);
    }

    private function extractRootDomain(string $fqdn): string
    {
        $clean = strtolower(trim((string) preg_replace('#^https?://#i', '', $fqdn)));
        $host = trim(explode('/', explode(':', $clean)[0])[0], '.');
        if ($host === '' || filter_var($host, FILTER_VALIDATE_IP)) {
            return '';
        }

        $parts = array_values(array_filter(explode('.', $host)));
        if (count($parts) <= 2) {
            return implode('.', $parts);
        }

        $multiLevelTlds = ['co.id', 'or.id', 'ac.id', 'go.id', 'web.id', 'my.id', 'biz.id', 'sch.id', 'net.id', 'co.uk', 'org.uk', 'com.au', 'co.jp'];
        $lastTwo = $parts[count($parts) - 2] . '.' . $parts[count($parts) - 1];
        if (in_array($lastTwo, $multiLevelTlds, true) && count($parts) >= 3) {
            return $parts[count($parts) - 3] . '.' . $lastTwo;
        }

        return $lastTwo;
    }

    private function fetchRdap(string $rootDomain): ?array
    {
        $endpoint = str_ends_with($rootDomain, '.id')
            ? "https://rdap.pandi.id/rdap/domain/{$rootDomain}"
            : "https://rdap.org/domain/{$rootDomain}";

        try {
            $resp = Http::timeout(10)
                ->withHeaders(['Accept' => 'application/rdap+json, application/json'])
                ->get($endpoint);

            if (! $resp->successful()) {
                return null;
            }

            $json = $resp->json();
            if (! is_array($json) || empty($json['ldhName'])) {
                return null;
            }

            $registrarName = null;
            $registrarUrl = null;
            $ianaId = null;
            $abuseEmail = null;
            $abusePhone = null;

            foreach (($json['entities'] ?? []) as $entity) {
                $roles = (array) ($entity['roles'] ?? []);
                if (in_array('registrar', $roles, true)) {
                    $registrarName = $this->extractVcardField($entity['vcardArray'] ?? [], 'fn') ?: ($entity['handle'] ?? null);
                    foreach (($entity['publicIds'] ?? []) as $pid) {
                        if (strtolower((string) ($pid['type'] ?? '')) === 'iana registrar id') {
                            $ianaId = (string) ($pid['identifier'] ?? '');
                        }
                    }
                    foreach (($entity['links'] ?? []) as $lnk) {
                        if (! empty($lnk['href']) && str_starts_with((string) $lnk['href'], 'http')) {
                            $registrarUrl = (string) $lnk['href'];
                            break;
                        }
                    }
                    foreach (($entity['entities'] ?? []) as $sub) {
                        if (in_array('abuse', (array) ($sub['roles'] ?? []), true)) {
                            $abuseEmail = $abuseEmail ?: $this->extractVcardField($sub['vcardArray'] ?? [], 'email');
                            $abusePhone = $abusePhone ?: $this->extractVcardField($sub['vcardArray'] ?? [], 'tel');
                        }
                    }
                }
                if (in_array('abuse', $roles, true)) {
                    $abuseEmail = $abuseEmail ?: $this->extractVcardField($entity['vcardArray'] ?? [], 'email');
                    $abusePhone = $abusePhone ?: $this->extractVcardField($entity['vcardArray'] ?? [], 'tel');
                }
            }

            $createdAt = null;
            $updatedAt = null;
            $expiresAt = null;
            foreach (($json['events'] ?? []) as $ev) {
                $action = strtolower((string) ($ev['eventAction'] ?? ''));
                $dateStr = $ev['eventDate'] ?? null;
                if (! $dateStr) {
                    continue;
                }
                if ($action === 'registration') {
                    $createdAt = $this->parseWhoisDate($dateStr);
                } elseif (in_array($action, ['last changed', 'last update of rdap database'], true) && $updatedAt === null) {
                    $updatedAt = $this->parseWhoisDate($dateStr);
                } elseif ($action === 'expiration') {
                    $expiresAt = $this->parseWhoisDate($dateStr);
                }
            }

            $nameservers = collect($json['nameservers'] ?? [])
                ->pluck('ldhName')
                ->filter()
                ->map(fn ($ns) => strtoupper((string) $ns))
                ->unique()
                ->values()
                ->all();

            $statuses = implode(', ', array_filter(array_map('strval', (array) ($json['status'] ?? []))));
            $dnssec = isset($json['secureDNS']['delegationSigned'])
                ? ($json['secureDNS']['delegationSigned'] ? 'signedDelegation' : 'unsigned')
                : null;

            return [
                'whois_domain' => strtoupper((string) ($json['ldhName'] ?? $rootDomain)),
                'whois_registry_id' => $json['handle'] ?? null,
                'whois_registrar' => $registrarName,
                'whois_registrar_url' => $registrarUrl,
                'whois_iana_id' => $ianaId,
                'whois_abuse_email' => $abuseEmail,
                'whois_abuse_phone' => $abusePhone,
                'whois_created_at' => $createdAt,
                'whois_updated_at' => $updatedAt,
                'whois_expires_at' => $expiresAt,
                'whois_status' => $statuses !== '' ? Str::limit($statuses, 250, '') : null,
                'whois_nameservers' => $nameservers,
                'whois_dnssec' => $dnssec,
                'whois_raw' => json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            ];
        } catch (Throwable) {
            return null;
        }
    }

    private function extractVcardField(array $vcardArray, string $fieldName): ?string
    {
        $items = $vcardArray[1] ?? [];
        if (! is_array($items)) {
            return null;
        }

        foreach ($items as $entry) {
            if (is_array($entry) && strtolower((string) ($entry[0] ?? '')) === strtolower($fieldName)) {
                $val = $entry[3] ?? null;
                if (is_string($val) && trim($val) !== '') {
                    return trim(str_replace('tel:', '', $val));
                }
            }
        }

        return null;
    }

    private function fetchWhoisPort43(string $rootDomain): ?array
    {
        $parts = explode('.', $rootDomain);
        $tld = end($parts) ?: '';
        $whoisServer = match ($tld) {
            'id' => 'whois.id',
            'com', 'net' => 'whois.verisign-grs.com',
            'org' => 'whois.pir.org',
            'io' => 'whois.nic.io',
            default => $this->resolveWhoisServerFromIana($tld),
        };

        if (! $whoisServer) {
            return null;
        }

        $raw = $this->queryWhoisSocket($whoisServer, $rootDomain);
        if ($raw === null) {
            return null;
        }

        $getFirst = static function (string $text, array $keys): ?string {
            foreach ($keys as $k) {
                if (preg_match('/^' . preg_quote($k, '/') . '\s*:\s*(.+)$/im', $text, $m)) {
                    $v = trim($m[1]);
                    if ($v !== '') {
                        return $v;
                    }
                }
            }
            return null;
        };

        preg_match_all('/^Name Server\s*:\s*(.+)$/im', $raw, $nsMatches);
        $nameservers = collect($nsMatches[1] ?? [])
            ->map(fn ($v) => strtoupper(trim((string) $v)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        preg_match_all('/^Domain Status\s*:\s*([^\s]+)/im', $raw, $stMatches);
        $statuses = implode(', ', array_unique(array_filter($stMatches[1] ?? [])));

        return [
            'whois_domain' => strtoupper($getFirst($raw, ['Domain Name']) ?: $rootDomain),
            'whois_registry_id' => $getFirst($raw, ['Registry Domain ID']),
            'whois_registrar' => $getFirst($raw, ['Registrar']),
            'whois_registrar_url' => $getFirst($raw, ['Registrar URL']),
            'whois_iana_id' => $getFirst($raw, ['Registrar IANA ID']),
            'whois_abuse_email' => $getFirst($raw, ['Registrar Abuse Contact Email']),
            'whois_abuse_phone' => $getFirst($raw, ['Registrar Abuse Contact Phone']),
            'whois_created_at' => $this->parseWhoisDate($getFirst($raw, ['Creation Date'])),
            'whois_updated_at' => $this->parseWhoisDate($getFirst($raw, ['Updated Date'])),
            'whois_expires_at' => $this->parseWhoisDate($getFirst($raw, ['Registry Expiry Date', 'Registrar Registration Expiration Date'])),
            'whois_status' => $statuses !== '' ? Str::limit($statuses, 250, '') : null,
            'whois_nameservers' => $nameservers,
            'whois_dnssec' => $getFirst($raw, ['DNSSEC']),
            'whois_raw' => $raw,
        ];
    }

    private function resolveWhoisServerFromIana(string $tld): ?string
    {
        $raw = $this->queryWhoisSocket('whois.iana.org', $tld);
        if ($raw && preg_match('/^whois\s*:\s*(\S+)/im', $raw, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    private function queryWhoisSocket(string $server, string $query): ?string
    {
        $errno = 0;
        $errstr = '';
        $fp = @fsockopen($server, 43, $errno, $errstr, 5.0);
        if (! $fp) {
            return null;
        }

        stream_set_timeout($fp, 5);
        fwrite($fp, $query . "\r\n");
        $out = '';
        while (! feof($fp)) {
            $out .= fgets($fp, 1024);
        }
        fclose($fp);

        return trim($out) !== '' ? $out : null;
    }

    private function parseWhoisDate(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::parse(trim($value))->format('Y-m-d H:i:s');
        } catch (Throwable) {
            return null;
        }
    }

    private function formatWhoisDate(?string $value): string
    {
        if ($value === null || trim($value) === '') {
            return '-';
        }

        try {
            return Carbon::parse($value)->format('d M Y H:i');
        } catch (Throwable) {
            return $value;
        }
    }
}
