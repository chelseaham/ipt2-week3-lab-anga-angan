<?php
declare(strict_types=1);

function apiGet(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$body, $status];
}
function h($value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

[$body, $status] = apiGet('https://jsonplaceholder.typicode.com/users');
$users = [];
$message = '';
if ($status !== 200) {
    $message = $status === 0
        ? 'Could not reach the API (status 0). Check your internet connection and try again.'
        : "The API returned status $status. Please try again later.";
} else {
    $decoded = json_decode((string) $body, true);
    if (is_array($decoded)) { $users = $decoded; }
    else { $message = 'The API response could not be read. Please try again later.'; }
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>User Directory</title>
<style>body{font:16px Arial,sans-serif;max-width:1000px;margin:30px auto;padding:0 18px;color:#111}h1{color:#174b79}.top{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}a{color:#075ca8}.button{display:inline-block;background:#174b79;color:#fff;padding:9px 13px;border-radius:4px;text-decoration:none}.card{background:#fff;border:1px solid #bbb;padding:12px;margin-top:16px;overflow-x:auto}table{border-collapse:collapse;width:100%;min-width:600px}th,td{text-align:left;padding:9px;border:1px solid #bbb}th{background:#e7eef5}.notice{padding:12px;background:#fff3df;border-left:4px solid #c56a00}</style></head><body>
<div class="top"><h1>Mini User Directory</h1><a class="button" href="newpost.php">Create a post</a></div>
<?php if ($message !== ''): ?><p class="notice"><?= h($message) ?></p><?php else: ?>
<p><?= count($users) ?> users loaded.</p><div class="card"><table>
<thead><tr><th>Name</th><th>Email</th><th>City</th><th>Company</th></tr></thead><tbody>
<?php foreach ($users as $user): $id = (int) ($user['id'] ?? 0); ?><tr>
<td><a href="posts.php?userId=<?= $id ?>"><?= h($user['name'] ?? '') ?></a></td>
<td><?= h($user['email'] ?? '') ?></td><td><?= h($user['address']['city'] ?? '') ?></td><td><?= h($user['company']['name'] ?? '') ?></td>
</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</body></html>
