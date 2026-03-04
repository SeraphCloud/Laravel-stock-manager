# Sistema de Gerenciamento de Estoque

Um sistema completo de gerenciamento de estoque desenvolvido com Laravel e Vue.js, utilizando Inertia.js para uma experiência de aplicação de página única (SPA).

## Visão Geral

Este sistema foi projetado para gerenciar produtos, matérias-primas, fornecedores, clientes, pedidos de compra, pedidos de venda, ordens de produção e movimentações de estoque. Oferece uma interface moderna e responsiva com funcionalidades completas de CRUD, relatórios e controle de estoque.

## Tecnologias Utilizadas

### Backend
- **Laravel 12.0** - Framework PHP
- **MySQL** - Banco de dados
- **Eloquent ORM** - Mapeamento objeto-relacional
- **API Resources** - Transformação de dados para API

### Frontend
- **Vue.js 3** - Framework JavaScript
- **Inertia.js** - Bridge entre Laravel e Vue.js
- **Tailwind CSS 4.0** - Framework CSS
- **Headless UI** - Componentes UI acessíveis
- **Heroicons** - Biblioteca de ícones
- **Vite** - Ferramenta de build

## Funcionalidades Principais

### Gestão de Produtos
- Cadastro de produtos com informações detalhadas
- Controle de estoque em tempo real
- Definição de estoque mínimo
- Categorização de produtos
- Gestão de receitas (matérias-primas necessárias)
- Relatórios de produtos com baixo estoque

### Gestão de Matérias-Primas
- Cadastro e controle de matérias-primas
- Rastreamento de consumo
- Alertas de baixo estoque

### Gestão de Fornecedores e Clientes
- Cadastro completo de fornecedores
- Gestão de informações de contato
- Cadastro de clientes para pedidos de venda

### Pedidos de Compra e Venda
- Criação e gerenciamento de pedidos de compra
- Processamento de pedidos de venda
- Controle de status dos pedidos
- Histórico completo de transações

### Ordens de Produção
- Criação de ordens de produção
- Controle de matérias-primas utilizadas
- Acompanhamento do status de produção

### Movimentações de Estoque
- Registro de todas as movimentações
- Controle de entradas e saídas
- Histórico detalhado com referências
- Relatórios de movimentações

### Relatórios
- Dashboard com indicadores principais
- Relatórios de estoque
- Relatórios de vendas e compras
- Análise de produtos com baixo estoque

## Estrutura do Projeto

```
stock-manager-laravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/          # Controladores da API
│   │   └── Web/          # Controladores Web
│   ├── Http/Requests/    # Classes de validação
│   ├── Models/           # Modelos Eloquent
│   ├── Policies/         # Políticas de autorização
│   ├── Providers/        # Service Providers
│   └── Services/         # Classes de serviço
├── database/
│   ├── migrations/       # Migrações do banco de dados
│   └── seeders/          # Seeders de dados
├── resources/
│   ├── js/
│   │   ├── Components/   # Componentes Vue.js
│   │   ├── Layouts/      # Layouts da aplicação
│   │   └── Pages/        # Páginas da aplicação
│   └── views/            # Views Blade
├── routes/
│   ├── api.php           # Rotas da API
│   ├── web.php           # Rotas web
│   └── auth.php          # Rotas de autenticação
└── tests/                # Testes
```

## Instalação

### Pré-requisitos
- PHP >= 8.2
- Composer
- Node.js e NPM
- MySQL ou MariaDB

### Passos para Instalação

1. Clone o repositório:
```bash
git clone <url-do-repositorio>
cd stock-manager-laravel
```

2. Instale as dependências do PHP:
```bash
composer install
```

3. Instale as dependências do Node.js:
```bash
npm install
```

4. Configure o arquivo `.env`:
```bash
cp .env.example .env
php artisan key:generate
```

5. Configure o banco de dados no arquivo `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stock_manager
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

6. Execute as migrações do banco de dados:
```bash
php artisan migrate
```

7. (Opcional) Popule o banco de dados com dados de exemplo:
```bash
php artisan db:seed
```

8. Compile os assets do frontend:
```bash
npm run dev
```

9. Inicie o servidor de desenvolvimento:
```bash
php artisan serve
```

## Uso

### Acessando a Aplicação
Após seguir os passos de instalação, acesse a aplicação em `http://localhost:8000`.

### Navegação
- **Dashboard**: Visão geral do sistema com indicadores principais
- **Produtos**: Gestão completa de produtos e estoque
- **Categorias**: Organização de produtos por categorias
- **Fornecedores**: Gestão de fornecedores
- **Clientes**: Gestão de clientes
- **Matérias-Primas**: Controle de matérias-primas
- **Pedidos de Compra**: Gerenciamento de compras
- **Pedidos de Venda**: Gerenciamento de vendas
- **Ordens de Produção**: Controle de produção
- **Movimentações**: Histórico de movimentações de estoque

## API

A aplicação oferece uma API RESTful completa para integração com outros sistemas. Os endpoints estão disponíveis em `/api` e incluem:

- `/api/categories` - Gestão de categorias
- `/api/products` - Gestão de produtos
- `/api/suppliers` - Gestão de fornecedores
- `/api/customers` - Gestão de clientes
- `/api/raw-materials` - Gestão de matérias-primas
- `/api/purchase-orders` - Pedidos de compra
- `/api/sale-orders` - Pedidos de venda
- `/api/production-orders` - Ordens de produção
- `/api/stock-movements` - Movimentações de estoque
- `/api/reports` - Relatórios

## Desenvolvimento

### Executando Testes
```bash
php artisan test
```

### Code Style
O projeto utiliza Laravel Pint para formatação de código:
```bash
./vendor/bin/pint
```

### Compilação de Assets
Para desenvolvimento:
```bash
npm run dev
```

Para produção:
```bash
npm run build
```

## Contribuição

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -am 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

## Licença

Este projeto está licenciado sob a Licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

## Suporte

Para suporte, dúvidas ou sugestões, por favor abra uma issue no repositório do projeto.
