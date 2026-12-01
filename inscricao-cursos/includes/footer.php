<footer class="rodape">
  <div class="container">
    <p><strong>Grão Técnico</strong> — Escola de Educação Profissional (projeto didático, paródia fictícia).</p>
    <p class="pequeno" title="Psiu... tente clicar 5 vezes na logo ou digitar a palavra &quot;jogar&quot;.">© <?= date('Y') ?> Grão Técnico • Cultivando profissionais de tecnologia</p>
  </div>
</footer>

<div id="banner-queda" class="banner-queda" hidden>
  <span id="texto-queda">O sistema parece estar fora do ar. Enquanto ele não volta, que tal um jogo?</span>
  <button type="button" class="btn btn-sm" id="jogar-queda">Jogar enquanto espero</button>
</div>

<div id="modal-jogo" class="modal" hidden>
  <div class="modal-caixa">
    <button type="button" class="fechar" id="fechar-jogo" aria-label="Fechar">&times;</button>
    <h3>Cobrinha do Grão</h3>
    <p class="pequeno">Colete os grãos sem bater nas paredes nem em você mesmo. Use as setas, WASD ou os botões.</p>
    <div class="placar">Grãos: <b id="pontos">0</b> &nbsp;•&nbsp; Recorde: <b id="recorde">0</b></div>
    <canvas id="tela" width="300" height="300"></canvas>
    <div class="direcional">
      <button type="button" data-d="cima">▲</button>
      <div><button type="button" data-d="esq">◀</button><button type="button" data-d="baixo">▼</button><button type="button" data-d="dir">▶</button></div>
    </div>
    <button type="button" class="btn" id="iniciar-jogo">Iniciar</button>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/jogo.js"></script>
</body>
</html>
