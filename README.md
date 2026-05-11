# Validade Alerta

MVP de micro-SaaS bootstrapped para pequenos comércios alimentícios no Brasil controlarem produtos próximos do vencimento sem planilhas complexas.

## Proposta

- Cadastrar produtos e lotes em menos de 5 minutos.
- Ver dashboard com status: vencido, vence hoje, atenção e ok.
- Gerar texto pronto para WhatsApp com itens críticos.
- Cobrança futura simples por loja, começando em R$29/mês.

## Stack planejada

- Laravel 12
- Vue 3 + Inertia
- MySQL
- Tailwind CSS

## Escopo do MVP

1. Cadastro de loja/usuário via autenticação padrão do Laravel.
2. Produtos com nome, categoria opcional e código interno opcional.
3. Lotes com quantidade, unidade, data de entrada, validade e local de armazenamento.
4. Dashboard com contadores e lista priorizada por vencimento.
5. Ações de marcar lote como descartado ou vendido.
6. Exportação simples CSV e texto para WhatsApp.

> Este repositório contém a implementação inicial. A instalação de dependências pode exigir acesso ao Packagist/NPM.

## Crítica dura da ideia

Esta ideia **não deve ser tratada como uma aposta segura**. Ela parece simples e vendável, mas pode falhar por motivos bem práticos: o usuário pode não querer cadastrar lotes, pode já resolver com planilha, pode exigir impressão de etiquetas desde o primeiro dia e pode considerar R$29/mês caro se não enxergar perda financeira imediata.

### Por que a ideia pode falhar

1. **A dor pode ser real, mas não urgente o bastante para pagar.** Pequenos comércios sabem que produto vence, mas muitos aceitam a perda como parte da operação. Se o prejuízo mensal percebido for baixo, o software vira “mais uma coisa para preencher”.
2. **O cadastro manual é o maior inimigo.** O MVP depende de alguém registrar produto, lote, quantidade, local e validade. Em loja pequena, a rotina é corrida; se o cadastro não acontecer no recebimento, o sistema fica desatualizado e perde credibilidade.
3. **A promessa compete com papel, caneta, etiqueta manual, Excel e WhatsApp.** A concorrência real não é só SaaS; é o método improvisado que já funciona “bem o suficiente”.
4. **Sem etiqueta, o produto pode parecer incompleto para food service.** Muitos concorrentes vendem controle de validade junto com impressão térmica, QR Code, cálculo de validade secundária e padronização operacional. Um dashboard sem impressão pode parecer fraco para restaurantes, padarias e cozinhas.
5. **O comprador pode querer um ERP, não um micro-SaaS isolado.** Se a loja já usa PDV/estoque, o dono pode perguntar por que deveria cadastrar a mesma informação em outro lugar.
6. **O benefício financeiro é difícil de provar no começo.** “Evitar desperdício” é atraente, mas sem medir perdas antes/depois, o cliente pode cancelar após a curiosidade inicial.
7. **O suporte pode virar consultoria sanitária ou operacional.** Donos podem pedir ajuda sobre prazo de validade, manipulação, etiqueta correta, fiscalização e processos internos. Isso foge do escopo de um SaaS simples.
8. **O nicho pode exigir operação presencial.** Para vender a padarias, restaurantes e mercados pequenos, talvez seja necessário visitar, configurar impressora, treinar equipe e cobrar barato — uma combinação ruim para micro-SaaS bootstrapped.

### Por que usuários talvez não paguem

- **Planilha grátis já resolve parcialmente.** Se o estabelecimento tem poucos SKUs ou baixa rotatividade, Excel/Google Sheets pode ser suficiente.
- **O custo mental é maior que o preço.** Mesmo por R$29/mês, o usuário precisa mudar rotina, treinar funcionário e confiar no cadastro. O atrito operacional pode pesar mais que a mensalidade.
- **O decisor não é quem sofre a dor.** Funcionários lidam com vencimentos; o dono paga a assinatura. Se a perda não chegar clara ao dono, a venda trava.
- **A dor aparece em ondas.** O cliente pode só lembrar do problema após fiscalização, descarte grande ou reclamação. Fora desses momentos, a urgência cai.
- **Clientes pequenos cancelam fácil.** Se não houver alerta automático, etiqueta, relatório de economia ou ritual semanal, o produto pode ser esquecido depois do teste.

### Concorrentes que podem vencer

Concorrentes especializados já comunicam uma proposta mais completa: controle de validade, etiquetas, QR Code, impressão térmica, rastreabilidade, conformidade e estoque. Exemplos encontrados na pesquisa incluem ValidaChef, EasyTag, DataCerta, Granobox, Validar Food, Printex, Etiqueta Ágil, Domina Food, Blitz da Validade e EtiquetaPro.

Eles podem vencer por alguns motivos:

- **Hardware e impressão térmica integrados.** Para cozinhas e padarias, etiqueta impressa é parte do fluxo físico; o MVP sem isso fica abstrato.
- **Posicionamento de conformidade.** Players como Granobox, Printex e Etiqueta Ágil comunicam padronização, ANVISA, CVS-5, rastreabilidade ou segurança de alimentos, o que gera mais confiança.
- **Mais funcionalidades por um ticket parecido.** Se um concorrente já inclui estoque, etiquetas, relatórios, app mobile, QR Code e multiusuário, o MVP precisa ser muito mais simples/barato ou extremamente nichado.
- **Canal de aquisição melhor.** Empresas que vendem consultoria, impressoras, etiquetas ou soluções para food service podem vender junto com implantação; um desenvolvedor solo depende mais de SEO e prospecção fria.
- **ERPs e PDVs existentes.** Sistemas de gestão maiores podem adicionar controle de validade como módulo e eliminar a necessidade de mais uma assinatura.

### Riscos legais e regulatórios

O risco legal não é altíssimo se o produto for apenas ferramenta de controle, mas também não é zero.

- **Vigilância sanitária e boas práticas.** Serviços de alimentação no Brasil seguem regras sanitárias, como a RDC 216/2004 da ANVISA. Se o produto sugerir conformidade automática, validade correta ou “adequação à vigilância”, assume uma responsabilidade que o MVP não tem como garantir.
- **Validade primária e secundária.** Alimentos fechados, abertos, manipulados, congelados ou fracionados podem ter regras diferentes. Se o sistema calcular validade automaticamente sem base técnica, pode induzir erro operacional.
- **Responsabilidade por produto vencido.** O SaaS deve deixar claro que a responsabilidade final de conferência e venda é do estabelecimento. Alertas falhos, cadastro incorreto ou indisponibilidade podem virar disputa com cliente.
- **LGPD.** O MVP não lida com dados sensíveis de saúde, mas terá dados pessoais de usuários, histórico operacional e talvez nomes de funcionários no futuro. Precisa de termos, política de privacidade, controle de acesso e exclusão de conta.
- **Promessas de economia.** Alegar percentuais fortes de redução de desperdício sem dados próprios pode ser marketing enganoso. Melhor vender como ferramenta de organização, não garantia de economia.

### Sinais de que devo abandonar a ideia

Abandone ou pivote sem dó se, após validação direta com pequenos negócios, aparecerem estes sinais:

1. **Menos de 3 em 15 entrevistados aceitarem testar com dados reais.** Curiosidade verbal não conta; precisa cadastrar produtos/lotes reais.
2. **Usuários não cadastrarem pelo menos 20 lotes na primeira semana.** Se o sistema fica vazio, a rotina não encaixou.
3. **Mais de 50% dos pilotos pedirem etiqueta/impressora antes de aceitar pagar.** Isso indica que o MVP sem hardware não resolve a dor central do nicho escolhido.
4. **Nenhum piloto aceitar pagar pelo menos R$29/mês após 14 dias.** Se todos querem gratuito, a dor não está monetizável nesse recorte.
5. **O principal pedido virar PDV, estoque completo, fiscal ou ERP.** Isso empurra o produto para uma categoria grande demais e com suporte pesado.
6. **O dono não souber estimar perdas por vencimento.** Sem métrica de prejuízo, fica difícil justificar assinatura recorrente.
7. **O uso depender de treinamento presencial frequente.** Micro-SaaS barato não suporta onboarding manual longo.
8. **A equipe ignorar alertas ou texto de WhatsApp.** Se o alerta não gera ação, o produto vira relatório decorativo.
9. **A aquisição orgânica não gerar conversas qualificadas.** Se SEO, grupos e prospecção leve não trouxerem donos reais, o CAC pode inviabilizar ticket baixo.
10. **Concorrente completo oferecer plano barato com etiqueta/app mobile.** Nesse caso, a diferenciação precisa mudar para um micro-nicho muito específico ou a ideia deve ser descartada.

### Hipótese mais frágil

A hipótese mais frágil é: **“pequenos comércios alimentícios pagarão mensalmente por um controle de validade separado, sem etiqueta e sem integração com estoque/PDV.”**

Essa hipótese precisa ser testada antes de investir em automação, design avançado ou integrações. O teste correto não é elogio em grupo de WhatsApp; é conseguir pilotos que cadastrem lotes reais e aceitem pagar uma mensalidade pequena depois do teste.

## Como instalar o Laravel nesta estrutura

O scaffold inicial deste repositório foi criado manualmente para contornar uma falha de rede no ambiente de geração. Por isso, se a branch não tiver a estrutura padrão completa do Laravel, **não basta rodar `composer install` e `npm install`**: esses comandos instalam dependências, mas não criam `artisan`, `config/`, `storage/`, `resources/views/app.blade.php`, `bootstrap/cache/` e outros arquivos do esqueleto da aplicação.

A partir desta revisão, a estrutura mínima padrão foi adicionada ao repositório. Para instalar em uma máquina local:

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Se você quiser reconstruir a aplicação a partir de um Laravel novo, use uma pasta temporária e copie os arquivos de domínio deste projeto para dentro dela:

```bash
composer create-project laravel/laravel validade-alerta-base
rsync -av app/ bootstrap/ config/ database/ public/ resources/ routes/ composer.json package.json vite.config.js validade-alerta-base/
cd validade-alerta-base
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Atenção: o MVP ainda usa middleware `auth` nas rotas, mas não inclui telas completas de login/registro. Para uma validação real, o próximo passo pragmático é instalar um starter kit oficial, como Laravel Breeze com Vue/Inertia, ou implementar autenticação mínima própria antes de testar com usuários.

### Erro "Please provide a valid cache path"

Se aparecer `InvalidArgumentException: Please provide a valid cache path`, o problema quase sempre é que as pastas internas de `storage/framework` não existem no checkout local. O Laravel precisa delas para cache, sessões e views compiladas.

Esta branch agora versiona os placeholders `.gitignore` necessários para manter estas pastas no Git:

- `storage/framework/cache/data/`
- `storage/framework/sessions/`
- `storage/framework/views/`
- `storage/framework/testing/`
- `bootstrap/cache/`

Se você estiver em uma cópia antiga da branch, corrija localmente com:

```bash
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/framework/testing bootstrap/cache
chmod -R ug+rw storage bootstrap/cache
php artisan optimize:clear
```

Em produção, garanta também que o usuário do PHP-FPM/servidor web consiga escrever em `storage/` e `bootstrap/cache/`.

## Combinação com um projeto Laravel criado via Composer

Este repositório agora segue uma estratégia de combinação mais segura:

1. **O esqueleto oficial do Laravel fica como base operacional**: `artisan`, `bootstrap/`, `config/`, `public/`, `resources/views/app.blade.php`, `storage/`, `routes/`, `phpunit.xml`, `.env.example`, `.gitignore` e `.editorconfig`.
2. **O domínio do MVP fica por cima da base**: models, migrations, controllers, requests, middleware, páginas Vue/Inertia, docs de produto e rotas específicas do Validade Alerta.
3. **A autenticação mínima foi adicionada no próprio projeto** para desbloquear o fluxo local sem depender imediatamente de Breeze: `/register`, `/login` e `/logout`.

Se você criou um Laravel limpo em outra pasta e quer combinar manualmente, mantenha o Laravel novo como base e copie estes blocos do MVP para dentro dele:

```bash
rsync -av app/Http/Controllers/ caminho-do-laravel/app/Http/Controllers/
rsync -av app/Http/Middleware/ caminho-do-laravel/app/Http/Middleware/
rsync -av app/Http/Requests/ caminho-do-laravel/app/Http/Requests/
rsync -av app/Models/ caminho-do-laravel/app/Models/
rsync -av resources/js/ caminho-do-laravel/resources/js/
rsync -av resources/css/ caminho-do-laravel/resources/css/
mkdir -p caminho-do-laravel/docs
cp resources/views/app.blade.php caminho-do-laravel/resources/views/app.blade.php
cp routes/web.php caminho-do-laravel/routes/web.php
cp docs/product-decision.md caminho-do-laravel/docs/product-decision.md
cp database/migrations/2026_05_10_000001_create_stores_table.php caminho-do-laravel/database/migrations/
cp database/migrations/2026_05_10_000002_create_products_table.php caminho-do-laravel/database/migrations/
cp database/migrations/2026_05_10_000003_create_batches_table.php caminho-do-laravel/database/migrations/
cp database/migrations/2026_05_10_000004_create_activity_logs_table.php caminho-do-laravel/database/migrations/
```


Não copie cegamente as migrations padrão (`users`, `cache`, `jobs`, `sessions`) para um Laravel recém-criado se ele já tiver essas tabelas. Nesse caso, mantenha as migrations padrão do Laravel novo e copie apenas as migrations de domínio do MVP: `stores`, `products`, `batches` e `activity_logs`.

Depois garanta que o Laravel novo também tenha as dependências do MVP:

```bash
composer require inertiajs/inertia-laravel
npm install vue @inertiajs/vue3 @vitejs/plugin-vue tailwindcss postcss autoprefixer
```

E registre o middleware de Inertia e o alias `has_store` em `bootstrap/app.php`, como está nesta branch. Sem isso, as páginas Inertia podem não compartilhar dados de sessão/usuário corretamente e o onboarding da loja não será protegido.

## Erro ao criar PR: `branch_no_history_in_common`

Se o botão **Criar PR** retornar `branch_no_history_in_common` com a mensagem `Branch has no history in common with trunk`, o problema não é o Laravel em si. É o histórico Git: a plataforma está tentando comparar a branch atual com uma branch base chamada `trunk`, mas o checkout local pode não ter essa referência, ou a branch foi criada a partir de um histórico desconectado.

Nesta branch, a referência local `trunk` deve apontar para o commit inicial do repositório e a branch de trabalho deve conter esse commit no histórico. Para conferir:

```bash
git branch --contains e6a747b
git merge-base work trunk
```

Se `trunk` não existir localmente, recrie a referência antes de tentar abrir o PR:

```bash
git branch trunk e6a747b
```

Se você estiver em outro clone que tem um remoto real, prefira buscar a base verdadeira e rebasear/cherry-pickar o MVP sobre ela:

```bash
git fetch origin
git checkout -b validade-alerta origin/trunk
# depois aplique os commits/arquivos do MVP nessa branch
```

Evite resolver isso criando um repositório Git novo do zero dentro da pasta do projeto, porque isso gera exatamente o sintoma de histórico sem ancestral comum com a trunk da plataforma.
