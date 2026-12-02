<?php
$jsPath = __DIR__ . '/../assets/js/novabank.js';
$jsVersion = file_exists($jsPath) ? filemtime($jsPath) : time();
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/novabank.js?v=<?= $jsVersion ?>"></script>
</body>
</html>