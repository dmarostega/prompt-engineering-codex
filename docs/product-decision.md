# Decisão de Produto — Validade Alerta

## Fontes consultadas

- Sebrae/ASN: o Brasil ultrapassou 24 milhões de empresas em funcionamento e mais de 12 milhões são MEIs, com forte presença de serviços e pequenos comércios.
- Sebrae: a categoria MEI inclui profissionais autônomos e pequenos comerciantes como mercearias, bares e alimentação.
- Concorrentes encontrados para validade/etiquetas/estoque: EasyTag, Granobox, Validar Food, Fixee, Printex, EuValido, ValidaEstoque, Whywaste, Tá Vencendo, Suflex e módulos de ERPs.
- Concorrentes encontrados para agenda/beleza: Trinks, Simples Agenda, Booksy, Fresha, AppBarber e Barbeiro.app.

## 10 ideias candidatas

| # | Ideia | Público-alvo | Dor resolvida | Concorrência | Diferencial possível | Técnica | Legal | Cobrança | Aquisição | Nota |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | Controle de validade simples | Padarias, mercearias, açougues pequenos, cafeterias | Perda por vencimento, retrabalho de planilha, risco de produto vencido exposto | Existem players de validade e ERPs, muitos mais completos | Ultra simples, sem impressora obrigatória, WhatsApp diário e SEO nichado | Baixa | Baixo/médio | R$29-R$79/mês por loja | SEO local, grupos de donos, prospecção leve | 8.6 |
| 2 | Agenda enxuta para prestadores de serviço sem marketplace | Barbeiros, manicures, estética simples | Esquecimento, buracos na agenda, confirmação manual | Forte em beleza | Foco em profissional solo que só quer link e lembrete | Média | Baixo | R$19-R$49/mês | Instagram, grupos locais | 6.8 |
| 3 | Controle de orçamentos e aprovações por WhatsApp | Marceneiros, vidraceiros, assistência técnica | Perder propostas e não saber follow-up | ERPs e apps genéricos | Proposta bonita + aceite simples | Baixa | Baixo | R$29-R$59/mês | SEO por nicho, LinkedIn, indicação | 7.8 |
| 4 | Checklist operacional diário | Franquias pequenas, cafeterias, lojas | Falta de padrão em abertura/fechamento | Trello, Notion, checklists corporativos | Checklists recorrentes por WhatsApp e evidência simples | Baixa | Baixo | R$39-R$99/mês | Prospecção B2B | 7.0 |
| 5 | Controle de equipamentos emprestados | Escolas livres, igrejas, produtoras pequenas | Sumir cabo, câmera, ferramenta | Planilhas e ERPs | Termo simples e lembrete de devolução | Baixa | Baixo | R$19-R$49/mês | SEO nichado | 6.5 |
| 6 | Gestão de encomendas sob medida | Confeitarias, marmitarias, personalizados | Pedido perdido no WhatsApp, datas e sinal | Muitos cardápios/pedidos | Kanban de encomendas com checklist e sinal manual | Média | Baixo/médio | R$29-R$69/mês | Instagram, SEO | 7.4 |
| 7 | Renovador de contratos e documentos recorrentes | Empresas de manutenção, fornecedores B2B | Esquecer vencimentos de contratos, seguros e certificados | CRMs e ERPs | Calendário simples e alertas | Baixa | Médio | R$39-R$99/mês | LinkedIn/prospecção | 6.9 |
| 8 | Portal de coleta de documentos para contadores | Escritórios contábeis pequenos | Cliente manda documento picado no WhatsApp | Muitos sistemas contábeis | Checklist por cliente e cobrança automática | Média | Médio alto por dados | R$59-R$99/mês | LinkedIn, indicação | 6.2 |
| 9 | Mini CRM de pós-venda para serviços locais | Oficinas, estética, pet shop | Cliente não volta; follow-up manual | CRMs e agenda | Reativação simples por etiquetas e datas | Média | Médio LGPD | R$29-R$69/mês | Prospecção local | 6.6 |
| 10 | Controle de reservas de espaços pequenos | Quadras, salões de festa, estúdios | Conflito de reserva e cobrança de sinal | Agendas e ERPs | Mapa semanal simples e comprovante | Média | Baixo | R$39-R$99/mês | SEO local | 7.1 |

## Avaliação por personas internas

| Ideia | Product Manager | Analista de Sistemas | Eng. Software | Growth/Marketing | Fundador Bootstrapped | Média |
|---|---:|---:|---:|---:|---:|---:|
| Controle de validade simples | 9 | 9 | 8 | 8 | 9 | 8.6 |
| Agenda enxuta | 7 | 7 | 7 | 6 | 7 | 6.8 |
| Orçamentos WhatsApp | 8 | 8 | 8 | 8 | 7 | 7.8 |
| Checklist operacional | 7 | 8 | 8 | 6 | 6 | 7.0 |
| Equipamentos emprestados | 6 | 7 | 8 | 6 | 6 | 6.6 |
| Encomendas sob medida | 8 | 7 | 7 | 8 | 7 | 7.4 |
| Renovador de documentos | 7 | 7 | 8 | 6 | 6 | 6.8 |
| Portal para contadores | 7 | 6 | 6 | 7 | 5 | 6.2 |
| CRM pós-venda | 7 | 7 | 6 | 7 | 6 | 6.6 |
| Reservas de espaços | 7 | 7 | 7 | 7 | 7 | 7.0 |

### Riscos por persona para a ideia escolhida

- Product Manager: o dono pode achar que planilha basta; precisa provar economia em perdas na primeira semana.
- Analista de Sistemas: controle de estoque completo pode crescer demais; manter lote e validade, não PDV.
- Engenheiro de Software: alertas automáticos via WhatsApp oficial aumentam custo e burocracia; começar com texto/link manual.
- Growth/Marketing: SEO demora; validar com prospecção manual em bairros, Google Maps e grupos locais.
- Fundador Bootstrapped: suporte pode virar consultoria operacional; limitar onboarding a modelos e vídeos curtos.

## Decisão consolidada

Escolha: **Controle de validade simples para pequenos comércios alimentícios**.

Motivos:

1. Dor frequente e objetiva: todo produto perecível tem data de validade.
2. Valor financeiro claro: reduzir perdas, retrabalho e exposição de produto vencido.
3. MVP cabe em CRUD + dashboard + exportações, sem integrações fiscais ou pagamento obrigatório.
4. Concorrência valida mercado, mas há espaço para versão barata, nichada e sem hardware obrigatório.
5. Aquisição pode começar por SEO de cauda longa e prospecção local, sem massa crítica.

## MVP em escopo mínimo

- Login e uma loja por usuário.
- Cadastro de produtos.
- Cadastro rápido de lotes com validade, quantidade e local.
- Dashboard com quatro estados: vencido, vence hoje, atenção de 7 dias e ok.
- Lista priorizada por vencimento.
- Marcar lote como vendido ou descartado.
- Texto pronto para WhatsApp com produtos críticos.
- Exportação CSV simples.

## Fora do MVP

- Impressão térmica e modelos de etiqueta.
- Integração com WhatsApp Business API.
- PDV, NF-e, NFC-e, SPED ou fiscal.
- Controle financeiro completo.
- App mobile nativo.
- IA para leitura de rótulos.
- Multiunidade, permissões avançadas e franquias.
- Marketplace de produtos próximos do vencimento.

## Roadmap em 3 fases

### Fase 1 — Validação manual

- Landing page simples.
- MVP CRUD + dashboard.
- 5 a 10 usuários acompanhados manualmente.
- Medir lotes cadastrados, frequência semanal e relatos de perda evitada.

### Fase 2 — Retenção e cobrança

- Assinatura manual via Pix recorrente/Asaas/Mercado Pago.
- Relatório semanal por e-mail.
- Importação CSV.
- Templates por nicho: padaria, mercearia, açougue e cafeteria.

### Fase 3 — Operação paga pequena

- Plano por loja.
- Alertas automáticos opcionais.
- Permissões simples por funcionário.
- Etiquetas PDF sem hardware proprietário.
- Página SEO por segmento e cidade.

## Precificação inicial

- Grátis por 14 dias, sem cartão.
- Essencial: R$29/mês, até 150 lotes ativos, 1 usuário.
- Operação: R$59/mês, lotes ilimitados, 3 usuários, CSV e relatório semanal.
- Plus: R$99/mês, multiusuário maior, etiquetas PDF e suporte prioritário.

## Arquitetura técnica inicial

- Laravel como monólito SaaS simples.
- Vue 3 com Inertia para telas rápidas sem API pública inicial.
- MySQL com índices por `store_id`, `expires_at` e `status`.
- Jobs futuros para e-mail semanal, mas MVP pode calcular sob demanda.
- Autorização por `store_id` em policies/scopes.
- Exportação CSV via controller dedicado.

## Entidades principais

- User: autenticação e dono da loja.
- Store: loja/estabelecimento.
- Product: item controlado.
- Batch: lote com validade, quantidade e status.
- ActivityLog: histórico simples de ações operacionais.

## LOG DE DECISÕES

### Decisão 1: escolher validade em vez de agenda

- Motivo: agenda para beleza já tem concorrência madura e aquisição disputada.
- Alternativas: agenda para barbeiros/manicures.
- Descarte: muitos players pagos e gratuitos, diferenciação fraca sem integrações.
- Risco: validade também tem concorrentes.
- Validação: entrevistar 15 pequenos comércios e conseguir 3 pilotos usando dados reais.

### Decisão 2: não imprimir etiquetas no MVP

- Motivo: hardware, formatação e suporte aumentam complexidade.
- Alternativas: Zebra/Elgin desde o início.
- Descarte: dependência operacional antes de provar valor.
- Risco: alguns clientes exigirem etiqueta.
- Validação: medir quantos pilotos pedem impressão antes de pagar.

### Decisão 3: começar sem WhatsApp API oficial

- Motivo: custo, aprovação e templates podem atrasar validação.
- Alternativas: integração oficial desde o MVP.
- Descarte: texto manual resolve o primeiro uso.
- Risco: menor automação percebida.
- Validação: observar se usuários copiam/enviam alertas manualmente.

### Decisão 4: evitar estoque/PDV/fiscal

- Motivo: risco legal e escopo explodem.
- Alternativas: ERP leve.
- Descarte: competir com sistemas estabelecidos e suporte fiscal.
- Risco: cliente pedir gestão completa.
- Validação: posicionar como complemento de validade e rejeitar demandas de PDV.

## LIMITES E INCERTEZAS

- Não há validação com entrevistas reais neste repositório; a decisão usa sinais públicos de concorrência e dados gerais de pequenos negócios.
- Preços de concorrentes variam e podem mudar rapidamente.
- O risco regulatório de alimentos depende de município, vigilância sanitária e operação do cliente; o produto deve ser ferramenta de controle, não consultoria sanitária.
- Aquisição por SEO pode demorar meses; a validação inicial deve usar prospecção direta.
- A disposição real de pagar R$29-R$59/mês precisa ser testada com pilotos pagos.
