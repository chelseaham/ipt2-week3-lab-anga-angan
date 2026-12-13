<?php
declare(strict_types=1);
function apiGet(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5]);
    $body = curl_exec($ch); $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    return [$body, $status];
}
function h($value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$rawId = $_GET['userId'] ?? '';
$userId = filter_var($rawId, FILTER_VALIDATE_INT);
$message = ''; $posts = []; $userName = '';
if ($rawId === '' || $userId === false || $userId < 1) {
    $message = 'No user selected.';
} else {
    [$body, $status] = apiGet('https://jsonplaceholder.typicode.com/posts?userId=' . (int) $userId);
    if ($status !== 200) {
        $message = $status === 0 ? 'Could not reach the API (status 0). Check your internet connection and try again.' : "The API returned status $status. Please try again later.";
    } else {
        $decoded = json_decode((string) $body, true);
        if (is_array($decoded)) { $posts = $decoded; } else { $message = 'The API response could not be read. Please try again later.'; }
        // Bonus: look up and display the user's name from the same public API.
        [$userBody, $userStatus] = apiGet('https://jsonplaceholder.typicode.com/users/' . (int) $userId);
        if ($userStatus === 200) {
            $user = json_decode((string) $userBody, true);
            $userName = is_array($user) ? (string) ($user['name'] ?? '') : '';
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>User Posts</title>
<style>body{font:16px/1.5 Arial,sans-serif;max-width:850px;margin:30px auto;padding:0 18px;color:#111}h1{color:#174b79}.card{background:#fff;border:1px solid #bbb;padding:16px;margin:14px 0}a{color:#075ca8}.notice{padding:12px;background:#fff3df;border-left:4px solid #c56a00}</style></head><body>
<p><a href="users.php">&larr; Back to users</a></p>
<?php if ($userName !== ''): ?><h1><?= h($userName) ?>'s Posts</h1><?php else: ?><h1>User Posts</h1><?php endif; ?>
<?php if ($message !== ''): ?><p class="notice"><?= h($message) ?></p><?php elseif ($posts === []): ?><p class="notice">This user has no posts.</p><?php else: ?>
<?php foreach ($posts as $post): ?><article class="card"><h2><?= h($post['title'] ?? '') ?></h2><p><?= nl2br(h($post['body'] ?? '')) ?></p></article><?php endforeach; ?>
<?php endif; ?><p><a href="users.php">Return to the user directory</a></p></body></html>
