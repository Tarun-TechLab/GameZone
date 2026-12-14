</main>

<footer class="footer">
    &copy; <?php echo date('Y'); ?> GameZone
</footer>

<script src="js/script.js"></script>
<?php if (isset($page_script)): ?>
    <script src="js/<?php echo e($page_script); ?>"></script>
<?php endif; ?>
</body>
</html>
