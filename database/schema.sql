-- BellezaPro SaaS - Schema Multi-Tenant
-- MySQL / MariaDB (XAMPP)

CREATE DATABASE IF NOT EXISTS bellezapro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bellezapro;

-- =====================================================
-- SUPER ADMIN / PLATAFORMA
-- =====================================================

CREATE TABLE IF NOT EXISTS super_admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS planos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0,
    limite_clientes INT DEFAULT 200,
    limite_funcionarios INT DEFAULT 3,
    limite_agendamentos INT DEFAULT 500,
    limite_armazenamento_mb INT DEFAULT 500,
    recursos JSON,
    destaque TINYINT(1) DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1,
    ordem INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cupons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    descricao VARCHAR(255),
    tipo ENUM('percentual','fixo') DEFAULT 'percentual',
    valor DECIMAL(10,2) NOT NULL,
    usos_maximos INT DEFAULT NULL,
    usos_atuais INT DEFAULT 0,
    valido_ate DATE DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- EMPRESAS (TENANTS)
-- =====================================================

CREATE TABLE IF NOT EXISTS empresas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    codigo_agendamento VARCHAR(32) DEFAULT NULL,
    nome_salao VARCHAR(200) NOT NULL,
    nome_fantasia VARCHAR(200),
    razao_social VARCHAR(200),
    documento VARCHAR(20),
    telefone VARCHAR(20),
    whatsapp VARCHAR(20),
    email VARCHAR(180) NOT NULL,
    cep VARCHAR(10),
    cidade VARCHAR(100),
    estado CHAR(2),
    rua VARCHAR(200),
    numero VARCHAR(20),
    complemento VARCHAR(100),
    bairro VARCHAR(100),
    logo VARCHAR(255),
    capa VARCHAR(255),
    cor_principal VARCHAR(7) DEFAULT '#6B46C1',
    plano_id INT UNSIGNED,
    status ENUM('ativa','trial','bloqueada','cancelada','pendente') DEFAULT 'trial',
    trial_ate DATE DEFAULT NULL,
    assinatura_ate DATE DEFAULT NULL,
    fuso_horario VARCHAR(50) DEFAULT 'America/Sao_Paulo',
    idioma VARCHAR(10) DEFAULT 'pt-BR',
    moeda VARCHAR(10) DEFAULT 'BRL',
    tema ENUM('claro','escuro','auto') DEFAULT 'claro',
    horario_abertura TIME DEFAULT '08:00:00',
    horario_fechamento TIME DEFAULT '20:00:00',
    dias_uteis JSON,
    avaliacao DECIMAL(2,1) DEFAULT 5.0,
    mostrar_landing TINYINT(1) DEFAULT 0,
    slogan VARCHAR(255) DEFAULT NULL,
    sobre TEXT DEFAULT NULL,
    instagram VARCHAR(180) DEFAULT NULL,
    facebook VARCHAR(180) DEFAULT NULL,
    tiktok VARCHAR(180) DEFAULT NULL,
    footer_texto TEXT DEFAULT NULL,
    vitrine_eyebrow VARCHAR(120) DEFAULT NULL,
    vitrine_titulo_agendar VARCHAR(120) DEFAULT NULL,
    vitrine_subtitulo_agendar VARCHAR(255) DEFAULT NULL,
    vitrine_btn_guest VARCHAR(120) DEFAULT NULL,
    vitrine_link_cortes VARCHAR(120) DEFAULT NULL,
    mostrar_tab_equipe TINYINT(1) DEFAULT 1,
    storage_usado_mb DECIMAL(10,2) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (plano_id) REFERENCES planos(id) ON DELETE SET NULL,
    INDEX idx_slug (slug),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- =====================================================
-- USUÁRIOS (por empresa)
-- =====================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(180),
    telefone VARCHAR(20),
    usuario VARCHAR(80),
    senha VARCHAR(255) NOT NULL,
    foto VARCHAR(255),
    tipo ENUM('admin','gerente','recepcionista','caixa','profissional','financeiro','estoque','visualizacao','cliente') DEFAULT 'profissional',
    cargo VARCHAR(100),
    cpf VARCHAR(14),
    data_nascimento DATE,
    data_admissao DATE,
    salario DECIMAL(10,2) DEFAULT 0,
    comissao_percentual DECIMAL(5,2) DEFAULT 0,
    comissao_fixa DECIMAL(10,2) DEFAULT 0,
    especialidades TEXT,
    permissoes JSON,
    ativo TINYINT(1) DEFAULT 1,
    email_confirmado TINYINT(1) DEFAULT 0,
    token_confirmacao VARCHAR(100),
    token_reset VARCHAR(100),
    token_reset_expira DATETIME,
    twofa_secret VARCHAR(100),
    twofa_ativo TINYINT(1) DEFAULT 0,
    ultimo_acesso DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    UNIQUE KEY uk_empresa_email (empresa_id, email),
    UNIQUE KEY uk_empresa_usuario (empresa_id, usuario),
    INDEX idx_empresa (empresa_id),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sessoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    empresa_id INT UNSIGNED NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    refresh_token VARCHAR(255),
    ip VARCHAR(45),
    user_agent TEXT,
    expira_em DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    INDEX idx_token (token)
) ENGINE=InnoDB;

-- =====================================================
-- CLIENTES
-- =====================================================

CREATE TABLE IF NOT EXISTS clientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    nome VARCHAR(150) NOT NULL,
    foto VARCHAR(255),
    cpf VARCHAR(14),
    rg VARCHAR(20),
    data_nascimento DATE,
    telefone VARCHAR(20),
    whatsapp VARCHAR(20),
    email VARCHAR(180),
    oauth_provider VARCHAR(20) DEFAULT NULL,
    oauth_id VARCHAR(120) DEFAULT NULL,
    is_guest TINYINT(1) DEFAULT 0,
    instagram VARCHAR(100),
    cep VARCHAR(10),
    cidade VARCHAR(100),
    estado CHAR(2),
    endereco TEXT,
    observacoes TEXT,
    alergias TEXT,
    preferencias TEXT,
    pontos_fidelidade INT DEFAULT 0,
    total_gasto DECIMAL(12,2) DEFAULT 0,
    ultima_visita DATE,
    indicado_por INT UNSIGNED DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    INDEX idx_empresa (empresa_id),
    INDEX idx_nome (empresa_id, nome),
    INDEX idx_telefone (empresa_id, telefone)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cliente_anexos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    cliente_id INT UNSIGNED NOT NULL,
    tipo ENUM('documento','antes','depois','outro') DEFAULT 'outro',
    arquivo VARCHAR(255) NOT NULL,
    nome_original VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- SERVIÇOS
-- =====================================================

CREATE TABLE IF NOT EXISTS categorias_servico (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    nome VARCHAR(100) NOT NULL,
    cor VARCHAR(7) DEFAULT '#6B46C1',
    ordem INT DEFAULT 0,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS servicos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    categoria_id INT UNSIGNED DEFAULT NULL,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT,
    tempo_minutos INT DEFAULT 60,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0,
    imagem VARCHAR(255),
    cor VARCHAR(7) DEFAULT '#6B46C1',
    comissao_percentual DECIMAL(5,2) DEFAULT NULL,
    ativo TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES categorias_servico(id) ON DELETE SET NULL,
    INDEX idx_empresa (empresa_id)
) ENGINE=InnoDB;

-- =====================================================
-- AGENDA
-- =====================================================

CREATE TABLE IF NOT EXISTS agendamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    cliente_id INT UNSIGNED,
    funcionario_id INT UNSIGNED,
    servico_id INT UNSIGNED,
    data_hora DATETIME NOT NULL,
    data_fim DATETIME,
    tempo_estimado INT DEFAULT 60,
    valor DECIMAL(10,2) DEFAULT 0,
    status ENUM('agendado','confirmado','em_atendimento','finalizado','cancelado','faltou','remarcado') DEFAULT 'agendado',
    pagamento_status ENUM('pendente','parcial','pago','estornado') DEFAULT 'pendente',
    forma_pagamento VARCHAR(50),
    observacoes TEXT,
    cor VARCHAR(7),
    lembrete_whatsapp TINYINT(1) DEFAULT 0,
    lembrete_email TINYINT(1) DEFAULT 0,
    lembrete_sms TINYINT(1) DEFAULT 0,
    recorrencia VARCHAR(50),
    recorrencia_pai_id INT UNSIGNED DEFAULT NULL,
    created_by INT UNSIGNED,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
    FOREIGN KEY (funcionario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE SET NULL,
    INDEX idx_empresa_data (empresa_id, data_hora),
    INDEX idx_status (empresa_id, status)
) ENGINE=InnoDB;

-- =====================================================
-- PRODUTOS / ESTOQUE / FORNECEDORES
-- =====================================================

CREATE TABLE IF NOT EXISTS fornecedores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    nome VARCHAR(150) NOT NULL,
    razao_social VARCHAR(200),
    documento VARCHAR(20),
    telefone VARCHAR(20),
    whatsapp VARCHAR(20),
    email VARCHAR(180),
    site VARCHAR(200),
    contato VARCHAR(150),
    cidade VARCHAR(100),
    estado CHAR(2),
    endereco TEXT,
    observacoes TEXT,
    ativo TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    INDEX idx_empresa (empresa_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categorias_produto (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    nome VARCHAR(100) NOT NULL,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    categoria_id INT UNSIGNED DEFAULT NULL,
    fornecedor_id INT UNSIGNED DEFAULT NULL,
    nome VARCHAR(150) NOT NULL,
    codigo VARCHAR(50),
    codigo_barras VARCHAR(50),
    marca VARCHAR(100),
    preco_compra DECIMAL(10,2) DEFAULT 0,
    preco_venda DECIMAL(10,2) DEFAULT 0,
    estoque_minimo INT DEFAULT 5,
    quantidade INT DEFAULT 0,
    validade DATE,
    localizacao VARCHAR(100),
    foto VARCHAR(255),
    observacoes TEXT,
    ativo TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES categorias_produto(id) ON DELETE SET NULL,
    FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL,
    INDEX idx_empresa (empresa_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS estoque_movimentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    produto_id INT UNSIGNED NOT NULL,
    tipo ENUM('entrada','saida','transferencia','inventario','baixa') NOT NULL,
    quantidade INT NOT NULL,
    quantidade_anterior INT,
    quantidade_nova INT,
    lote VARCHAR(50),
    validade DATE,
    motivo VARCHAR(255),
    usuario_id INT UNSIGNED,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    INDEX idx_empresa (empresa_id)
) ENGINE=InnoDB;

-- =====================================================
-- FINANCEIRO
-- =====================================================

CREATE TABLE IF NOT EXISTS categorias_financeiras (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    nome VARCHAR(100) NOT NULL,
    tipo ENUM('receita','despesa') NOT NULL,
    cor VARCHAR(7) DEFAULT '#6B46C1',
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS centros_custo (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    nome VARCHAR(100) NOT NULL,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lancamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    tipo ENUM('receita','despesa') NOT NULL,
    categoria_id INT UNSIGNED,
    centro_custo_id INT UNSIGNED,
    descricao VARCHAR(255) NOT NULL,
    valor DECIMAL(12,2) NOT NULL,
    data_vencimento DATE,
    data_pagamento DATE,
    status ENUM('pendente','pago','parcial','cancelado','vencido') DEFAULT 'pendente',
    forma_pagamento ENUM('dinheiro','pix','cartao_credito','cartao_debito','boleto','cheque','transferencia','outro') DEFAULT 'dinheiro',
    parcelas INT DEFAULT 1,
    parcela_atual INT DEFAULT 1,
    agendamento_id INT UNSIGNED,
    cliente_id INT UNSIGNED,
    fornecedor_id INT UNSIGNED,
    observacoes TEXT,
    created_by INT UNSIGNED,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    INDEX idx_empresa_data (empresa_id, data_vencimento),
    INDEX idx_tipo (empresa_id, tipo)
) ENGINE=InnoDB;

-- =====================================================
-- CAIXA
-- =====================================================

CREATE TABLE IF NOT EXISTS caixas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    valor_abertura DECIMAL(12,2) DEFAULT 0,
    valor_fechamento DECIMAL(12,2),
    valor_esperado DECIMAL(12,2),
    diferenca DECIMAL(12,2),
    status ENUM('aberto','fechado') DEFAULT 'aberto',
    aberto_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    fechado_em DATETIME,
    observacoes TEXT,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_empresa_status (empresa_id, status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS caixa_movimentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    caixa_id INT UNSIGNED NOT NULL,
    tipo ENUM('entrada','saida','sangria','suprimento') NOT NULL,
    valor DECIMAL(12,2) NOT NULL,
    forma_pagamento VARCHAR(50),
    descricao VARCHAR(255),
    lancamento_id INT UNSIGNED,
    usuario_id INT UNSIGNED,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (caixa_id) REFERENCES caixas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- COMISSÕES
-- =====================================================

CREATE TABLE IF NOT EXISTS comissoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    funcionario_id INT UNSIGNED NOT NULL,
    agendamento_id INT UNSIGNED,
    servico_id INT UNSIGNED,
    valor_servico DECIMAL(10,2),
    percentual DECIMAL(5,2),
    valor_comissao DECIMAL(10,2) NOT NULL,
    status ENUM('pendente','paga','cancelada') DEFAULT 'pendente',
    data_referencia DATE,
    pago_em DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    FOREIGN KEY (funcionario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_empresa (empresa_id)
) ENGINE=InnoDB;

-- =====================================================
-- FIDELIDADE / MARKETING
-- =====================================================

CREATE TABLE IF NOT EXISTS fidelidade_regras (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    pontos_por_real DECIMAL(5,2) DEFAULT 1,
    cashback_percentual DECIMAL(5,2) DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cupons_empresa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    codigo VARCHAR(50) NOT NULL,
    descricao VARCHAR(255),
    tipo ENUM('percentual','fixo') DEFAULT 'percentual',
    valor DECIMAL(10,2) NOT NULL,
    usos_maximos INT,
    usos_atuais INT DEFAULT 0,
    valido_ate DATE,
    ativo TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    UNIQUE KEY uk_empresa_codigo (empresa_id, codigo)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS campanhas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    mensagem TEXT,
    canal ENUM('whatsapp','email','sms') DEFAULT 'whatsapp',
    status ENUM('rascunho','agendada','enviada','cancelada') DEFAULT 'rascunho',
    agendada_para DATETIME,
    enviada_em DATETIME,
    total_enviados INT DEFAULT 0,
    created_by INT UNSIGNED,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- AUDITORIA / LOGS / NOTIFICAÇÕES
-- =====================================================

CREATE TABLE IF NOT EXISTS auditoria (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED,
    usuario_id INT UNSIGNED,
    acao VARCHAR(100) NOT NULL,
    tabela VARCHAR(100),
    registro_id INT UNSIGNED,
    dados_anteriores JSON,
    dados_novos JSON,
    ip VARCHAR(45),
    user_agent TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_empresa (empresa_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notificacoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED,
    titulo VARCHAR(200) NOT NULL,
    mensagem TEXT,
    tipo VARCHAR(50) DEFAULT 'info',
    lida TINYINT(1) DEFAULT 0,
    link VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id, lida)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS login_attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identificador VARCHAR(180) NOT NULL,
    ip VARCHAR(45),
    sucesso TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_identificador (identificador, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS backups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    arquivo VARCHAR(255) NOT NULL,
    tamanho_mb DECIMAL(10,2),
    tipo ENUM('manual','automatico') DEFAULT 'manual',
    created_by INT UNSIGNED,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suporte_tickets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED,
    assunto VARCHAR(200) NOT NULL,
    mensagem TEXT,
    status ENUM('aberto','em_andamento','resolvido','fechado') DEFAULT 'aberto',
    prioridade ENUM('baixa','media','alta') DEFAULT 'media',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS depoimentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    empresa VARCHAR(150),
    cidade VARCHAR(100),
    texto TEXT NOT NULL,
    avaliacao TINYINT DEFAULT 5,
    foto VARCHAR(255),
    ativo TINYINT(1) DEFAULT 1,
    ordem INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS faq (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pergunta VARCHAR(255) NOT NULL,
    resposta TEXT NOT NULL,
    ordem INT DEFAULT 0,
    ativo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- =====================================================
-- SEEDS
-- =====================================================

INSERT INTO planos (codigo, nome, descricao, preco, limite_clientes, limite_funcionarios, limite_agendamentos, limite_armazenamento_mb, recursos, destaque, ordem) VALUES
('basico', 'Básico', 'Ideal para salões iniciantes', 59.90, 200, 3, 500, 500, '["agenda","clientes","servicos","financeiro_basico"]', 0, 1),
('profissional', 'Profissional', 'Para salões em crescimento', 99.90, 1000, 15, 3000, 2048, '["agenda","clientes","servicos","financeiro","estoque","comissoes","relatorios","whatsapp"]', 1, 2),
('premium', 'Premium', 'Recursos ilimitados e prioridade', 179.90, -1, -1, -1, 10240, '["all"]', 0, 3);

INSERT INTO faq (pergunta, resposta, ordem) VALUES
('Posso testar grátis?', 'Sim! Oferecemos 14 dias de teste grátis no plano Profissional, sem necessidade de cartão de crédito.', 1),
('Meus dados ficam seguros?', 'Sim. Cada empresa possui dados totalmente isolados, com criptografia de senhas, backups e proteção contra ataques.', 2),
('Funciona no celular?', 'Sim. O sistema é 100% responsivo e funciona perfeitamente em Android e iPhone pelo navegador.', 3),
('Posso cancelar a qualquer momento?', 'Sim. Não há fidelidade. Você pode cancelar ou alterar o plano quando quiser.', 4),
('Como funciona o multiempresa?', 'Cada salão recebe uma URL exclusiva (ex: site.com/meu-salao) e só acessa seus próprios dados.', 5);

INSERT INTO depoimentos (nome, empresa, cidade, texto, avaliacao, ordem) VALUES
('Amanda Silva', 'Studio Glamour', 'São Paulo / SP', 'Depois que o cliente passou a agendar pelo link, parei de interromper o atendimento para responder WhatsApp. Agenda e financeiro finalmente no mesmo lugar.', 5, 1),
('Carlos Mendes', 'Barber King', 'Rio de Janeiro / RJ', 'O chat de agendamento é rápido e os clientes amam não precisar baixar app. No painel eu vejo caixa, comissão e estoque sem planilha.', 5, 2),
('Juliana Costa', 'Espaço Bella', 'Belo Horizonte / MG', 'A vitrine personalizada e o mapa no contato passam profissionalismo. Em 14 dias de teste já organizei a equipe toda.', 5, 3),
('Rafael Souza', 'Garagem do Corte', 'Porto Alegre / RS', 'Simples de usar no celular. O cliente escolhe horário sozinho e eu só confirmo na agenda — voltou a paz no salão.', 5, 4);
