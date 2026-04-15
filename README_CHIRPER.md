# Chirper - Página de Login

Uma página de login moderna e responsiva para o projeto **Chirper**, construída com **Laravel 12**, **Tailwind CSS** e **Blade**.

## 📋 O que foi feito

Este projeto implementa as páginas de **Login** e **Registro** completas com os seguintes componentes:

### 1. **Controller de Autenticação** (`app/Http/Controllers/Auth/LoginController.php`)

O `LoginController` gerencia toda a lógica de autenticação com três métodos principais:

- **`show()`**: Exibe o formulário de login
- **`store(Request $request)`**: Processa o envio do formulário, valida as credenciais e cria a sessão do usuário
- **`destroy(Request $request)`**: Encerra a sessão do usuário (logout)

**Validações implementadas:**
- E-mail obrigatório e válido
- Senha obrigatória
- Suporte a "Lembrar de mim"
- Regeneração de sessão para segurança

### 2. **View de Login** (`resources/views/auth/login.blade.php`)

Uma interface de usuário moderna e profissional com:

- **Design responsivo** que funciona em desktop, tablet e mobile
- **Tailwind CSS** para estilização elegante e moderna
- **Validação visual** com feedback de erros em tempo real
- **Componentes:**
  - Campo de e-mail com validação
  - Campo de senha com placeholder seguro
  - Checkbox "Lembrar de mim"
  - Botão de envio com hover effects
  - Links para cadastro (estrutura pronta para implementação futura)

### 3. **Rotas** (`routes/web.php`)

Cinco rotas configuradas para o fluxo de autenticação:

```php
GET  /login       → Exibe o formulário de login (middleware: guest)
POST /login       → Processa o login (middleware: guest)
GET  /register    → Exibe o formulário de registro (middleware: guest)
POST /register    → Processa o registro (middleware: guest)
POST /logout      → Encerra a sessão (middleware: auth)
```

## 🚀 Como usar

### Pré-requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- SQLite (já incluído no projeto)

### Instalação

1. **Clonar o repositório:**
```bash
git clone <seu-repositorio>
cd chirper
```

2. **Instalar dependências PHP:**
```bash
composer install
```

3. **Instalar dependências Node.js:**
```bash
npm install
```

4. **Compilar os assets:**
```bash
npm run build
```

5. **Executar as migrations (se necessário):**
```bash
php artisan migrate
```

### Executar o servidor

```bash
php artisan serve
```

O servidor estará disponível em `http://localhost:8000`

Acesse a página de login em: `http://localhost:8000/login`

## 🔐 Credenciais de teste

O projeto inclui um usuário de teste no banco de dados:

- **E-mail:** `test@example.com`
- **Senha:** `password`

Para criar mais usuários de teste, execute:
```bash
php artisan tinker
```

Depois, no console Tinker:
```php
\App\Models\User::create([
    'name' => 'Seu Nome',
    'email' => 'seu@email.com',
    'password' => bcrypt('sua-senha'),
]);
```

## 📁 Estrutura do projeto

```
chirper/
├── app/
│   └── Http/
│       └── Controllers/
│           └── Auth/
│               └── LoginController.php      # Controller de autenticação
├── resources/
│   ├── css/
│   │   └── app.css                         # Estilos (Tailwind)
│   ├── js/
│   │   └── app.js                          # JavaScript
│   └── views/
│       ├── auth/
│       │   └── login.blade.php             # View de login
│       └── home.blade.php                  # Home page
├── routes/
│   └── web.php                             # Rotas da aplicação
├── database/
│   ├── migrations/                         # Migrações
│   └── database.sqlite                     # Banco de dados
├── config/
│   ├── auth.php                            # Configuração de autenticação
│   └── ...
└── public/
    └── build/                              # Assets compilados
```

## 🎨 Tecnologias utilizadas

| Tecnologia | Versão | Descrição |
|-----------|--------|-----------|
| **Laravel** | 12.x | Framework PHP moderno |
| **Tailwind CSS** | 4.x | Framework CSS utilitário |
| **Blade** | 12.x | Template engine do Laravel |
| **Vite** | 7.x | Build tool para assets |
| **PHP** | 8.2+ | Linguagem de programação |
| **SQLite** | 3.x | Banco de dados |

## 🔧 Recursos implementados

✅ Formulário de login com validação  
✅ Formulário de registro completo  
✅ Autenticação e criação de usuários com Laravel Auth  
✅ Middleware de proteção (guest/auth)  
✅ Regeneração de sessão para segurança  
✅ Tratamento de erros com feedback visual  
✅ Design responsivo com Tailwind CSS  
✅ Suporte a "Lembrar de mim"  
✅ Logout seguro  

## 📝 Próximos passos (sugestões)

- [ ] Implementar recuperação de senha
- [ ] Adicionar página de cadastro (register)
- [ ] Implementar verificação de e-mail
- [ ] Adicionar autenticação com redes sociais
- [ ] Implementar rate limiting para login
- [ ] Adicionar testes automatizados
- [ ] Configurar HTTPS em produção
- [ ] Implementar 2FA (autenticação de dois fatores)

## 📚 Documentação útil

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Blade Template Engine](https://laravel.com/docs/blade)
- [Laravel Authentication](https://laravel.com/docs/authentication)

## 📄 Licença

Este projeto é licenciado sob a licença MIT - veja o arquivo LICENSE para detalhes.

## 👨‍💻 Autor

Desenvolvido como parte do projeto Chirper.

---

**Última atualização:** 14 de Abril de 2026

Para dúvidas ou sugestões, abra uma issue no repositório!
