# Tiny Dreams - Dashboard de Vendas

Sistema completo de e-commerce com dashboard analítico para a loja Tiny Dreams (Funko Pops Disney).

## 🚀 Funcionalidades

### Loja Virtual
- Catálogo de produtos com filtros por preço
- Carrinho de compras interativo
- Sistema de checkout completo
- Integração com API para salvamento de pedidos
- Design responsivo e animações

### Dashboard Analítico
- Gráficos de faturamento mensal
- Análise de produtos mais vendidos
- Estatísticas de clientes e vendas
- Edição de dados em tempo real
- Integração com banco de dados MySQL

## 📋 Pré-requisitos

- **XAMPP** (Apache + MySQL + PHP)
- Navegador web moderno
- Conexão com internet (para busca de CEP)

## 🛠️ Instalação e Configuração

### 1. Configurar XAMPP
1. Baixe e instale o XAMPP
2. Inicie o Apache e MySQL no painel de controle
3. Acesse `http://localhost/phpmyadmin` para verificar se o MySQL está funcionando

### 2. Configurar o Projeto
1. Coloque os arquivos na pasta `htdocs` do XAMPP
2. Acesse `http://localhost/portfólio/api/setup.php`
3. Execute os passos de configuração:
   - Testar conexão
   - Inicializar banco de dados
   - Inserir dados de exemplo

### 3. Acessar o Sistema
- **Loja Virtual**: `http://localhost/portfólio/loja.html`
- **Dashboard**: `http://localhost/portfólio/dashboard/dash.html`
- **Setup**: `http://localhost/portfólio/api/setup.php`

## 📊 Como Usar o Dashboard

### Visualização de Dados
- O dashboard mostra automaticamente dados reais dos pedidos salvos
- Gráficos são atualizados em tempo real
- Estatísticas incluem vendas, clientes e produtos

### Edição de Dados
1. **Produtos**: Adicione/edite produtos no gráfico de pizza
2. **Faturamento**: Modifique valores mensais na tabela
3. **Notas**: Salve lembretes e ideias
4. **Dados Brutos**: Visualize o JSON completo dos dados

### Integração com Loja
- Pedidos feitos na loja aparecem automaticamente no dashboard
- Dados são salvos tanto localmente quanto no banco MySQL
- Sistema funciona offline (dados locais) e online (banco de dados)

## 🗄️ Estrutura do Banco de Dados

### Tabela `orders`
- Informações do pedido (ID, data, pagamento, status)
- Dados do cliente (nome, email, telefone, CPF)
- Endereço de entrega completo
- Totais (subtotal, frete, desconto, total)

### Tabela `order_items`
- Itens de cada pedido
- Produto, preço e quantidade
- Relacionamento com a tabela orders

## 🔧 Arquivos da API

- `config.php` - Configurações de conexão com banco
- `orders_create.php` - Criar novos pedidos
- `orders_list.php` - Listar pedidos existentes
- `test_connection.php` - Testar conexão com banco
- `init_database.php` - Inicializar banco e tabelas
- `seed_data.php` - Inserir dados de exemplo
- `clear_data.php` - Limpar todos os dados
- `setup.php` - Interface de configuração

## 🎨 Personalização

### Cores e Tema
- Dashboard usa tema "Jasmine" (azul e dourado)
- Loja usa tema "Disney" (roxo e dourado)
- Cores podem ser alteradas nas variáveis CSS

### Produtos
- Adicione novos produtos editando o array `products` em `loja.html`
- Imagens devem estar na pasta `img/`
- Preços e descrições podem ser modificados

## 🐛 Solução de Problemas

### Dashboard não carrega dados
1. Verifique se o XAMPP está rodando
2. Acesse o setup e teste a conexão
3. Verifique se o banco foi inicializado

### Erro de conexão com banco
1. Confirme que o MySQL está ativo no XAMPP
2. Verifique as credenciais em `api/config.php`
3. Execute o script de inicialização

### Dados não aparecem
1. Verifique se há pedidos no banco
2. Use o setup para inserir dados de exemplo
3. Confirme que a API está respondendo

## 📱 Responsividade

- Sistema funciona em desktop, tablet e mobile
- Interface se adapta automaticamente ao tamanho da tela
- Gráficos são responsivos e interativos

## 🔄 Atualizações

O sistema foi projetado para ser facilmente atualizável:
- Dados são salvos em formato JSON estruturado
- API permite expansão futura
- Código modular e bem documentado

## 📞 Suporte

Para dúvidas ou problemas:
1. Verifique este README
2. Use o sistema de setup integrado
3. Consulte os logs do navegador (F12)

---

**Tiny Dreams** - Siga as luzes, colecione magia ✨

