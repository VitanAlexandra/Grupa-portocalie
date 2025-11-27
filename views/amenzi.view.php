<?php include 'partials/header.view.php'; ?>
<body>
    <?php include 'partials/nav.view.php'; ?>
    <div class="container">
        <div class="form">
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="nume">Nume</label>
                    <input type="text" name="nume" id="nume">
                </div>
                <div class="mb-3">
                    <label for="faptas">Faptas</label>
                    <input type="text" name="faptas" id="faptas">
                </div>
                <button type="submit" class="btn-save">Save</button>
            </form>
        </div>
        <div class="faptasi">
            <h4>Lista amenzilor</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nume</th>
                        <th>Faptas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($rows as $faptas): ?>
                        <tr>
                            <td><?= htmlspecialchars($faptas->id ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($faptas->nume ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($faptas->faptas ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>