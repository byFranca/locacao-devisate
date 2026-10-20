</main>

<footer class="rodape-site">
    <div class="rodape-conteudo">
        <p>© <?= date("Y") ?> Devisate Construções</p>

        <nav aria-label="Links do rodapé">

            <a href="#">Fale com a Devisate Construções</a>
        </nav>
    </div>
</footer>

<script>
    const BASE_URL = <?= json_encode(BASE_URL) ?>;
</script>

<script src="<?= BASE_URL ?>/assets/js/menu.js"></script>
<script src="<?= BASE_URL ?>/assets/js/tema.js"></script>
</body>

</html>