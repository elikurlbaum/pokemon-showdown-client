<?php

$forum_id = 3;

include __DIR__ . '/../../config/news.inc.php';

include '../style/wrapper.inc.php';

$page = 'news';
$pageTitle = "News";

function readableDate($time=0) {
	if (!$time) {
		$time = time();
	}
	return date('M j, Y',$time);
}

includeHeader();

?>
		<div class="main" style="max-width:8in;">

<?php
	foreach ($latestNewsCache as $topic_id) {
		$topic = $newsCache[$topic_id];
?>
			<p>
				<h1><?php echo htmlspecialchars($topic['title']); ?></h1>
				<?php echo @$topic['summary_html'] ?>
				<p>
					&mdash;<strong><?php echo $topic['authorname']; ?></strong> <small class="date">on <?php echo readableDate($topic['date']); ?></small> <small><a href="/news/<?= $topic['topic_id'] ?>"><?= isset($topic['details']) ? 'Read more' : 'Permalink' ?></a></small>
				</p>
			</p>
<?php
	}

?>

		</div>
<?php

includeFooter();

?>
