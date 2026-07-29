<?php
/**
 * BellezaPro - Rotas
 */

use App\Core\Router;

$router = new Router();

// Landing
$router->get('/', 'LandingController@index');
$router->get('/criar-empresa', 'LandingController@criarEmpresa');
$router->post('/criar-empresa', 'LandingController@salvarEmpresa');
$router->get('/entrar', 'AuthController@entrarGlobal');
$router->post('/entrar', 'AuthController@entrarGlobalPost');

// OAuth callbacks (globais)
$router->get('/oauth/google/callback', 'ClientePortalController@oauthCallbackGoogle');
$router->get('/oauth/facebook/callback', 'ClientePortalController@oauthCallbackFacebook');

// Link público curto estilo Markey: /b/{codigo}
$router->get('/b/{codigo}', 'AgendarController@porCodigo');

// Super Admin
$router->get('/superadmin/login', 'SuperAdminController@loginForm');
$router->post('/superadmin/login', 'SuperAdminController@login');
$router->get('/superadmin/logout', 'SuperAdminController@logout');
$router->get('/superadmin', 'SuperAdminController@index', ['SuperAdminMiddleware']);
$router->get('/superadmin/empresas', 'SuperAdminController@empresas', ['SuperAdminMiddleware']);
$router->post('/superadmin/empresas/status', 'SuperAdminController@statusEmpresa', ['SuperAdminMiddleware']);
$router->get('/superadmin/planos', 'SuperAdminController@planos', ['SuperAdminMiddleware']);
$router->post('/superadmin/planos', 'SuperAdminController@salvarPlano', ['SuperAdminMiddleware']);
$router->get('/superadmin/cupons', 'SuperAdminController@cupons', ['SuperAdminMiddleware']);
$router->post('/superadmin/cupons', 'SuperAdminController@salvarCupom', ['SuperAdminMiddleware']);
$router->post('/superadmin/notificar', 'SuperAdminController@notificar', ['SuperAdminMiddleware']);

// Vitrine pública do salão (divulgação)
$router->get('/{slug}', 'SalonController@vitrine', ['TenantMiddleware']);

// Tenant auth (equipe — discreto)
$router->get('/{slug}/login', 'AuthController@loginForm', ['TenantMiddleware']);
$router->get('/{slug}/equipe', 'AuthController@equipeForm', ['TenantMiddleware']);
$router->post('/{slug}/equipe', 'AuthController@login', ['TenantMiddleware']);
$router->post('/{slug}/login', 'AuthController@login', ['TenantMiddleware']);
$router->get('/{slug}/logout', 'AuthController@logout', ['TenantMiddleware']);
$router->get('/{slug}/recuperar', 'AuthController@recuperarForm', ['TenantMiddleware']);
$router->post('/{slug}/recuperar', 'AuthController@recuperar', ['TenantMiddleware']);
$router->get('/{slug}/redefinir/{token}', 'AuthController@redefinirForm', ['TenantMiddleware']);
$router->post('/{slug}/redefinir/{token}', 'AuthController@redefinir', ['TenantMiddleware']);

// Portal do cliente: Google / Facebook / convidado + chat Markey
$router->get('/{slug}/cliente', 'ClientePortalController@index', ['TenantMiddleware']);
$router->get('/{slug}/cliente/oauth/{provider}', 'ClientePortalController@oauthStart', ['TenantMiddleware']);
$router->post('/{slug}/cliente/oauth-demo', 'ClientePortalController@oauthDemo', ['TenantMiddleware']);
$router->post('/{slug}/cliente/convidado', 'ClientePortalController@continuarSemLogin', ['TenantMiddleware']);
$router->get('/{slug}/cliente/logout', 'ClientePortalController@logout', ['TenantMiddleware']);
$router->get('/{slug}/agendar', 'AgendarController@index', ['TenantMiddleware']);
$router->post('/{slug}/agendar/enviar', 'AgendarController@enviar', ['TenantMiddleware']);

$auth = ['TenantMiddleware', 'AuthMiddleware'];

// Dashboard
$router->get('/{slug}/dashboard', 'DashboardController@index', $auth);

// Agenda
$router->get('/{slug}/agenda', 'AgendaController@index', $auth);
$router->post('/{slug}/agenda', 'AgendaController@salvar', $auth);
$router->post('/{slug}/agenda/status', 'AgendaController@status', $auth);
$router->post('/{slug}/agenda/excluir', 'AgendaController@excluir', $auth);
$router->post('/{slug}/agenda/mover', 'AgendaController@mover', $auth);

// Clientes
$router->get('/{slug}/clientes', 'ClienteController@index', $auth);
$router->get('/{slug}/clientes/novo', 'ClienteController@form', $auth);
$router->get('/{slug}/clientes/{id}', 'ClienteController@show', $auth);
$router->get('/{slug}/clientes/{id}/editar', 'ClienteController@form', $auth);
$router->post('/{slug}/clientes', 'ClienteController@salvar', $auth);
$router->post('/{slug}/clientes/excluir', 'ClienteController@excluir', $auth);

// Serviços
$router->get('/{slug}/servicos', 'ServicoController@index', $auth);
$router->post('/{slug}/servicos', 'ServicoController@salvar', $auth);
$router->post('/{slug}/servicos/excluir', 'ServicoController@excluir', $auth);

// Funcionários
$router->get('/{slug}/funcionarios', 'FuncionarioController@index', $auth);
$router->get('/{slug}/funcionarios/novo', 'FuncionarioController@form', $auth);
$router->get('/{slug}/funcionarios/{id}/editar', 'FuncionarioController@form', $auth);
$router->post('/{slug}/funcionarios', 'FuncionarioController@salvar', $auth);
$router->post('/{slug}/funcionarios/excluir', 'FuncionarioController@excluir', $auth);

// Produtos / Estoque / Fornecedores
$router->get('/{slug}/produtos', 'ProdutoController@index', $auth);
$router->post('/{slug}/produtos', 'ProdutoController@salvar', $auth);
$router->post('/{slug}/produtos/excluir', 'ProdutoController@excluir', $auth);
$router->get('/{slug}/estoque', 'EstoqueController@index', $auth);
$router->post('/{slug}/estoque', 'EstoqueController@movimentar', $auth);
$router->get('/{slug}/fornecedores', 'FornecedorController@index', $auth);
$router->post('/{slug}/fornecedores', 'FornecedorController@salvar', $auth);
$router->post('/{slug}/fornecedores/excluir', 'FornecedorController@excluir', $auth);

// Financeiro / Caixa / Comissões
$router->get('/{slug}/financeiro', 'FinanceiroController@index', $auth);
$router->post('/{slug}/financeiro', 'FinanceiroController@salvar', $auth);
$router->post('/{slug}/financeiro/excluir', 'FinanceiroController@excluir', $auth);
$router->get('/{slug}/caixa', 'CaixaController@index', $auth);
$router->post('/{slug}/caixa/abrir', 'CaixaController@abrir', $auth);
$router->post('/{slug}/caixa/movimentar', 'CaixaController@movimentar', $auth);
$router->post('/{slug}/caixa/fechar', 'CaixaController@fechar', $auth);
$router->get('/{slug}/comissoes', 'ComissaoController@index', $auth);
$router->post('/{slug}/comissoes/pagar', 'ComissaoController@pagar', $auth);

// Relatórios / Marketing / Fidelidade / Config
$router->get('/{slug}/relatorios', 'RelatorioController@index', $auth);
$router->get('/{slug}/relatorios/gerar', 'RelatorioController@gerar', $auth);
$router->get('/{slug}/marketing', 'MarketingController@index', $auth);
$router->post('/{slug}/marketing', 'MarketingController@salvar', $auth);
$router->get('/{slug}/fidelidade', 'FidelidadeController@index', $auth);
$router->post('/{slug}/fidelidade', 'FidelidadeController@salvar', $auth);
$router->get('/{slug}/configuracoes', 'ConfigController@index', $auth);
$router->post('/{slug}/configuracoes/empresa', 'ConfigController@salvarEmpresa', $auth);
$router->post('/{slug}/configuracoes/usuario', 'ConfigController@salvarUsuario', $auth);
$router->post('/{slug}/configuracoes/galeria', 'ConfigController@salvarGaleria', $auth);
$router->post('/{slug}/configuracoes/vitrine', 'ConfigController@salvarVitrine', $auth);

return $router;
