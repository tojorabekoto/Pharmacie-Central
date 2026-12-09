<h3>Page public</h3>
<?php if ($connected): ?>
    <p style="color: green;">
        ✓ Database connected successfully!
    </p>
<?php else: ?>
    <p style="color: red;">
        ✗ Database connection failed!
    </p>
<?php endif; ?>