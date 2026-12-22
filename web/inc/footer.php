</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <p>
            &copy; 2025-<?= date('Y') ?>
            <a href="<?= e($site['author_url']) ?>"><?= e($site['author']) ?></a>
            &middot; <?= e(t('footer.license')) ?>
            <a href="https://www.gnu.org/licenses/gpl-3.0.html">GPL-3.0-or-later</a>
            <?= e(t('footer.license_end')) ?>
        </p>
        <?php if ($site['source_url'] !== ''): ?>
            <p><a href="<?= e($site['source_url']) ?>"><?= e(t('footer.source')) ?></a></p>
        <?php endif; ?>
    </div>
</footer>
</body>
</html>
