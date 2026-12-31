<?php
declare(strict_types=1);

/** Escape untrusted strings for HTML text and attributes. */
function h(mixed $value): string
{
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tone_name(mixed $tone): string
{
    $allowed = ['azalea', 'lemon', 'sky', 'mint', 'persimmon', 'lilac', 'cobalt', 'pine'];
    return is_string($tone) && in_array($tone, $allowed, true) ? $tone : 'lemon';
}

function artist_is_visible(array $artist, bool $preview): bool
{
    return !empty($artist['published']) && ($preview || !empty($artist['permission']));
}

/** @return array<string, array<string, mixed>> Artists in settings order, keyed by id. */
function visible_artists(array $settings): array
{
    $preview = !empty($settings['preview']);
    $result = [];
    foreach (($settings['artists'] ?? []) as $artist) {
        if (!is_array($artist) || !artist_is_visible($artist, $preview)) {
            continue;
        }
        $id = $artist['id'] ?? '';
        if (!is_string($id) || preg_match('/^[a-z0-9-]+$/', $id) !== 1) {
            continue;
        }
        $artist['tone'] = tone_name($artist['tone'] ?? 'lemon');
        foreach (['name_ko', 'name_en', 'reading', 'initial', 'type', 'label', 'bio', 'instagram_url'] as $field) {
            $artist[$field] = is_string($artist[$field] ?? null) ? $artist[$field] : '';
        }
        $result[$id] = $artist;
    }
    return $result;
}

function instagram_post_url(mixed $value): ?string
{
    if (!is_string($value)) {
        return null;
    }
    $parts = parse_url(trim($value));
    if (!is_array($parts) || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
        || !in_array(strtolower((string) ($parts['host'] ?? '')), ['instagram.com', 'www.instagram.com'], true)) {
        return null;
    }
    $path = (string) ($parts['path'] ?? '');
    if (preg_match('~^/(?:p|reel|tv)/[A-Za-z0-9_-]+/?$~', $path) !== 1) {
        return null;
    }
    return 'https://www.instagram.com' . rtrim($path, '/') . '/';
}

function instagram_profile_url(mixed $value): ?string
{
    if (!is_string($value)) {
        return null;
    }
    $parts = parse_url(trim($value));
    if (!is_array($parts) || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
        || !in_array(strtolower((string) ($parts['host'] ?? '')), ['instagram.com', 'www.instagram.com'], true)) {
        return null;
    }
    $path = (string) ($parts['path'] ?? '');
    if (preg_match('~^/[A-Za-z0-9._]+/?$~', $path) !== 1) {
        return null;
    }
    return 'https://www.instagram.com' . rtrim($path, '/') . '/';
}

/** @return array<int, array<string, mixed>> Valid visible posts, newest first. */
function visible_posts(array $settings, array $artists): array
{
    $preview = !empty($settings['preview']);
    $knownArtistIds = [];
    foreach (($settings['artists'] ?? []) as $configuredArtist) {
        if (is_array($configuredArtist) && is_string($configuredArtist['id'] ?? null)) {
            $knownArtistIds[$configuredArtist['id']] = true;
        }
    }
    $posts = [];
    foreach (($settings['posts'] ?? []) as $registrationOrder => $post) {
        if (!is_array($post) || empty($post['published'])) {
            continue;
        }
        $artistId = is_string($post['artist_id'] ?? null) ? $post['artist_id'] : '';
        if (!isset($artists[$artistId])) {
            if (!isset($knownArtistIds[$artistId])) {
                error_log('MOYEO: post for an unknown artist skipped.');
            }
            continue;
        }
        if (!$preview && empty($post['permission'])) {
            continue;
        }
        $url = instagram_post_url($post['url'] ?? null);
        if ($url === null) {
            error_log('MOYEO: invalid Instagram post URL skipped.');
            continue;
        }
        $postedAt = is_string($post['posted_at'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $post['posted_at']) === 1
            ? $post['posted_at'] : '';
        $tags = array_values(array_unique(array_filter($post['tags'] ?? [], 'is_string')));
        $posts[] = [
            'artist_id' => $artistId,
            'type' => in_array($post['type'] ?? '', ['投稿', 'リール'], true) ? $post['type'] : '投稿',
            'title' => is_string($post['title'] ?? null) ? $post['title'] : '',
            'tags' => $tags,
            'url' => $url,
            'posted_at' => $postedAt,
            '_registration_order' => (int) $registrationOrder,
        ];
    }
    usort($posts, static fn (array $a, array $b): int => strcmp($b['posted_at'], $a['posted_at']));
    return $posts;
}

function artist_display_name(array $artist): string
{
    return $artist['name_ko'] !== '' ? $artist['name_ko'] : $artist['name_en'];
}

function artist_name_length(array $artist): float
{
    $name = artist_display_name($artist);
    preg_match_all('/./us', $name, $matches);
    $length = 0.0;
    foreach ($matches[0] as $char) {
        $length += preg_match('/^[\x{AC00}-\x{D7A3}]$/u', $char) === 1 ? 1.0 : 0.9;
    }
    return max(1.0, $length);
}

/** @return int[] Stable 16–100px heights for the artist's 48-bar waveform. */
function waveform_bars(string $id): array
{
    $hash = hash('sha384', $id, true);
    $bars = [];
    for ($i = 0; $i < 48; $i++) {
        $envelope = 0.45 + 0.55 * sin(M_PI * ($i + 0.5) / 48);
        $bars[] = (int) round(16 + 84 * $envelope * ord($hash[$i]) / 255);
    }
    return $bars;
}

function jamo_line(string $initial): string
{
    $paths = [
        'ㄱ' => 'M12 18H82V94', 'ㄴ' => 'M18 6V82H94', 'ㄷ' => 'M90 18H18V82H94', 'ㄹ' => 'M12 14H84V50H18V86H94',
        'ㅁ' => 'M16 16H84V84H16Z', 'ㅂ' => 'M18 6V84H82V6M18 46H82', 'ㅅ' => 'M50 8Q48 62 8 92M50 40Q62 76 92 92',
        'ㅇ' => 'M50 12a38 38 0 1 0 .01 0Z', 'ㅈ' => 'M10 16H90M50 16Q48 64 8 92M50 46Q62 78 92 92',
        'ㅊ' => 'M32 8H68M10 28H90M50 28Q48 70 8 94M50 54Q62 82 92 94', 'ㅋ' => 'M12 16H82V94M12 52H82',
        'ㅌ' => 'M90 14H18V86H94M18 50H86', 'ㅍ' => 'M8 16H92M30 16V84M70 16V84M8 84H92', 'ㅎ' => 'M32 8H68M10 27H90M50 40a26 26 0 1 0 .01 0Z',
    ];
    return isset($paths[$initial])
        ? '<svg class="jamo-line" viewBox="0 0 100 100" aria-hidden="true"><path pathLength="1" d="' . $paths[$initial] . '"/></svg>'
        : '';
}

function fold_initials(string $value): string
{
    return strtr($value, [
        'ㄲ' => 'ㄱ', 'ㄸ' => 'ㄷ', 'ㅃ' => 'ㅂ', 'ㅆ' => 'ㅅ', 'ㅉ' => 'ㅈ',
        'ㄳ' => 'ㄱㅅ', 'ㄵ' => 'ㄴㅈ', 'ㄶ' => 'ㄴㅎ', 'ㄺ' => 'ㄹㄱ', 'ㄻ' => 'ㄹㅁ', 'ㄼ' => 'ㄹㅂ',
        'ㄽ' => 'ㄹㅅ', 'ㄾ' => 'ㄹㅌ', 'ㄿ' => 'ㄹㅍ', 'ㅀ' => 'ㄹㅎ', 'ㅄ' => 'ㅂㅅ',
    ]);
}

function hangul_initials(string $value): string
{
    $table = ['ㄱ', 'ㄲ', 'ㄴ', 'ㄷ', 'ㄸ', 'ㄹ', 'ㅁ', 'ㅂ', 'ㅃ', 'ㅅ', 'ㅆ', 'ㅇ', 'ㅈ', 'ㅉ', 'ㅊ', 'ㅋ', 'ㅌ', 'ㅍ', 'ㅎ'];
    preg_match_all('/[가-힣]/u', $value, $matches);
    $result = '';
    foreach ($matches[0] as $char) {
        $result .= $table[intdiv(mb_ord($char, 'UTF-8') - 0xAC00, 588)];
    }
    return fold_initials($result);
}

function search_normalize(string $value): string
{
    if (class_exists('Normalizer')) {
        $value = Normalizer::normalize($value, Normalizer::FORM_C) ?: $value;
    }
    // c also makes hiragana and katakana spellings equivalent for Japanese readings.
    $value = mb_convert_kana($value, 'asKV', 'UTF-8');
    $value = mb_strtolower(mb_convert_kana($value, 'c', 'UTF-8'), 'UTF-8');
    return preg_replace('/[^\p{L}\p{N}]+/u', '', $value) ?? '';
}

/** @return string[] */
function search_terms(mixed $query): array
{
    if (!is_string($query)) {
        return [];
    }
    $query = mb_substr(mb_scrub($query, 'UTF-8'), 0, 50, 'UTF-8');
    $parts = preg_split('/[\s\x{3000}]+/u', $query, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    return array_values(array_unique(array_filter(array_map('search_normalize', $parts), static fn (string $term): bool => $term !== '')));
}

/** @param string[] $terms @param string[] $fields */
function search_matches(array $terms, array $fields, string $nameKo): bool
{
    if ($terms === []) {
        return false;
    }
    $fields = array_map('search_normalize', $fields);
    $initials = hangul_initials($nameKo);
    foreach ($terms as $term) {
        $hit = preg_match('/^[ㄱ-ㅎ]+$/u', $term) === 1 && str_contains($initials, fold_initials($term));
        foreach ($fields as $field) {
            $hit = $hit || str_contains($field, $term);
        }
        if (!$hit) {
            return false;
        }
    }
    return true;
}

/** @return string[] */
function artist_search_fields(array $artist): array
{
    return array_values(array_filter([$artist['name_ko'], $artist['name_en'], $artist['reading'], $artist['type'], $artist['label']], static fn (string $v): bool => $v !== ''));
}

/** @return string[] Visible tags ordered by frequency, then first appearance. */
function popular_tags(array $posts): array
{
    $counts = [];
    $order = [];
    foreach ($posts as $post) {
        foreach ($post['tags'] as $tag) {
            if ($tag === '') {
                continue;
            }
            if (!isset($counts[$tag])) {
                $counts[$tag] = 0;
                $order[$tag] = (int) ($post['_registration_order'] ?? count($order)) * 100 + count($order);
            }
            $counts[$tag]++;
        }
    }
    $tags = array_keys($counts);
    usort($tags, static fn (string $a, string $b): int => ($counts[$b] <=> $counts[$a]) ?: ($order[$a] <=> $order[$b]));
    return array_slice($tags, 0, 12);
}
