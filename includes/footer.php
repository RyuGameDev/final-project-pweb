    <?php if (current_user()): ?>
                </main>
            </div>
        </div>
    <?php else: ?>
        </main>
    <?php endif; ?>
    <div class="confirm-modal" id="confirmModal" aria-hidden="true" hidden>
        <div class="confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
            <span class="confirm-icon">!</span>
            <h2 id="confirmTitle">Konfirmasi aksi</h2>
            <p id="confirmMessage">Data yang dipilih akan dihapus.</p>
            <div class="confirm-actions">
                <button class="btn" type="button" data-confirm-cancel>Batal</button>
                <button class="btn danger" type="button" data-confirm-ok>Hapus</button>
            </div>
        </div>
    </div>
    <script src="/assets/js/app.js?v=<?= e($assetVersion ?? (string) time()) ?>"></script>
</body>
</html>
