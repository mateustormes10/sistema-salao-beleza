<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Criar Empresa — <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="landing-page">
<?php $landingActive = 'criar'; require BASE_PATH . '/views/landing/partials/nav.php'; ?>

<main class="landing-auth landing-auth-wide">
  <div class="container landing-auth-wrap" style="max-width:840px">
    <div class="page-header" style="margin-bottom:1.5rem;text-align:left">
      <div>
        <h1>Criar minha empresa</h1>
        <p class="text-muted">14 dias grátis. Sem cartão de crédito.</p>
      </div>
    </div>

    <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>

    <form method="post" action="<?= url('criar-empresa') ?>" enctype="multipart/form-data" class="card">
      <div class="card-body">
        <?= csrf_field() ?>
        <h3 class="card-title mb-2">Dados do salão</h3>
        <div class="form-row">
          <div class="form-group"><label>Nome do salão *</label><input class="form-control" name="nome_salao" value="<?= old('nome_salao') ?>" required></div>
          <div class="form-group"><label>Nome fantasia</label><input class="form-control" name="nome_fantasia" value="<?= old('nome_fantasia') ?>"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Razão Social</label><input class="form-control" name="razao_social" value="<?= old('razao_social') ?>"></div>
          <div class="form-group"><label>CPF/CNPJ</label><input class="form-control" name="documento" value="<?= old('documento') ?>"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Telefone</label><input class="form-control" name="telefone" data-mask="phone" value="<?= old('telefone') ?>"></div>
          <div class="form-group"><label>WhatsApp</label><input class="form-control" name="whatsapp" data-mask="phone" value="<?= old('whatsapp') ?>"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>E-mail *</label><input type="email" class="form-control" name="email" value="<?= old('email') ?>" required></div>
          <div class="form-group"><label>Senha *</label><input type="password" class="form-control" name="senha" minlength="6" required></div>
        </div>

        <h3 class="card-title mb-2 mt-3">Endereço</h3>
        <div class="form-row">
          <div class="form-group"><label>CEP</label><input class="form-control" name="cep" data-cep value="<?= old('cep') ?>"></div>
          <div class="form-group"><label>Cidade</label><input class="form-control" name="cidade" value="<?= old('cidade') ?>"></div>
          <div class="form-group"><label>Estado</label><input class="form-control" name="estado" maxlength="2" value="<?= old('estado') ?>"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Rua</label><input class="form-control" name="rua" value="<?= old('rua') ?>"></div>
          <div class="form-group"><label>Número</label><input class="form-control" name="numero" value="<?= old('numero') ?>"></div>
          <div class="form-group"><label>Complemento</label><input class="form-control" name="complemento" value="<?= old('complemento') ?>"></div>
        </div>

        <h3 class="card-title mb-2 mt-3">Identidade visual</h3>
        <div class="form-row">
          <div class="form-group"><label>Logo</label><input type="file" class="form-control" name="logo" accept="image/*"></div>
          <div class="form-group"><label>Foto de capa</label><input type="file" class="form-control" name="capa" accept="image/*"></div>
          <div class="form-group"><label>Cor principal</label><input type="color" class="form-control" name="cor_principal" value="<?= old('cor_principal', '#6B46C1') ?>" style="height:46px;padding:4px"></div>
        </div>

        <h3 class="card-title mb-2 mt-3">Plano</h3>
        <div class="form-row">
          <?php foreach ($planos as $p): ?>
          <label class="card" style="padding:1rem;cursor:pointer;border:2px solid <?= ($planoSelecionado===$p['codigo'])?'var(--primary)':'var(--border)' ?>">
            <input type="radio" name="plano" value="<?= e($p['codigo']) ?>" <?= $planoSelecionado===$p['codigo']?'checked':'' ?>>
            <strong><?= e($p['nome']) ?></strong> — <?= money($p['preco']) ?>/mês
          </label>
          <?php endforeach; ?>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-full mt-3">Criar empresa e começar</button>
      </div>
    </form>
  </div>
</main>

<?php require BASE_PATH . '/views/landing/partials/footer.php'; ?>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
