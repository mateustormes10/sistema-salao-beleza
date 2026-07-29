<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Empresa não encontrada — BellezaPro</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<div class="error-page">
  <div>
    <div style="font-size:4rem;margin-bottom:1rem;opacity:.5"><i class="fa-solid fa-store-slash"></i></div>
    <h1>Empresa não encontrada</h1>
    <p class="text-muted mb-3" style="max-width:400px;margin:0 auto 1.5rem">
      A empresa <strong><?= e($slug ?? '') ?></strong> não existe ou foi removida.
    </p>
    <div class="flex gap-2" style="justify-content:center;flex-wrap:wrap">
      <a href="<?= url('criar-empresa') ?>" class="btn btn-primary">Criar minha empresa</a>
      <a href="<?= url() ?>" class="btn btn-outline">Voltar para página inicial</a>
    </div>
  </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</body>
</html>
