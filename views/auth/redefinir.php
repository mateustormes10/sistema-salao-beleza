<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Redefinir senha</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body style="background:var(--bg);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem">
<div class="card" style="width:min(420px,100%)">
  <div class="card-body">
    <h1 style="font-size:1.4rem">Nova senha</h1>
    <form method="post" action="<?= url($empresa['slug'].'/redefinir/'.$token) ?>">
      <?= csrf_field() ?>
      <div class="form-group"><label>Nova senha</label><input type="password" class="form-control" name="senha" minlength="6" required></div>
      <div class="form-group"><label>Confirmar senha</label><input type="password" class="form-control" name="senha_confirma" minlength="6" required></div>
      <button class="btn btn-primary w-full" type="submit">Salvar senha</button>
    </form>
  </div>
</div>
</body>
</html>
