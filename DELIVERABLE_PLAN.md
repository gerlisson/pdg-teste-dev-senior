# Deliverable Plan – Marine Labs API (Laravel)

Este documento descreve o **plano de ataque detalhado** para cada uma das seis issues identificadas na auditoria da API Marine Labs. O objetivo é demonstrar a análise, estratégia técnica e plano de implementação de cada problema antes das alterações no código.

---

## Issue 1 – Ingestão Massiva de Amostras (`POST /marine-labs/ingest-samples`)

### Resumo

Processamento de grandes volumes é realizado de forma síncrona, causando latência extrema e timeouts.

### Causa Raiz

Execução inline de loops massivos sem uso de filas ou jobs.

### Estratégia Proposta

Delegar o processamento para **Jobs em fila**. O endpoint apenas despacha a tarefa e retorna uma resposta imediata (HTTP `202 Accepted`).

### Passos Concretos

1. Criar `IngestSamplesJob` (implements `ShouldQueue`) e mover a lógica pesada para ele.
2. No Service/Controller, validar dados e chamar `dispatch()`.
3. Processar em lotes usando `DB::table()->insert($chunk)` e `DB::transaction()`.
4. Retornar resposta com `job_id` ou status `accepted`.
5. Configurar queue driver e criar logs/métricas de performance.

### Testes

* **Feature:** resposta rápida e job despachado (`Queue::fake()`).
* **Unit:** execução do job e validação de integridade dos dados.

### Validação

Executar o payload massivo e verificar resposta imediata + inserções corretas em background.

### Riscos

Concorrência gerando duplicatas → usar idempotency keys.

### Commit

`feat(ingest): dispatch IngestSamplesJob and process ingestion in background`

---

## Issue 2 – Consultas N+1 no Resumo de Expedições (`GET /expeditions/summary`)

### Resumo

Número de queries cresce linearmente com os relatórios e observações.

### Causa Raiz

Lazy loading de relacionamentos nos Resources ou Services.

### Estratégia Proposta

Usar **Eager Loading** (`with(['reports.observations'])`) e otimizar selects e contagens.

### Passos Concretos

1. Identificar o Repository/Service responsável pela consulta.
2. Aplicar eager loading e limitar colunas carregadas.
3. Ajustar Resource para evitar queries adicionais.
4. Monitorar com `DB::listen()` ou `QueryLog` para garantir redução.

### Testes

* **Feature:** compara payload e contagem de queries.
* **Unit:** valida performance no `ExpeditionSummaryService`.

### Validação

Testar com dezenas de relatórios e garantir número constante de queries.

### Commit

`fix(expeditions): eager-load reports and observations to avoid N+1`

---

## Issue 3 – Cache Desatualizado em Calibrações (`POST /calibrations`)

### Resumo

Cache permanece com valores antigos após nova calibração.

### Causa Raiz

Cache fixo sem invalidação no momento do `save()`.

### Estratégia Proposta

Incluir **invalidação e renovação imediata** da chave de cache após salvar.

### Passos Concretos

1. Criar helper `CalibrationCache::refreshFor($labId, $instrument)`.
2. No service de criação, após salvar, chamar `Cache::forget()` e `Cache::put()` com novo valor.
3. Leituras passam a usar `Cache::remember()`.

### Testes

* **Feature:** validar que após nova calibração o cache reflete valor atualizado.
* **Unit:** usar `Cache::fake()` e checar chamadas `put`/`forget`.

### Validação

Criar 2 calibrações seguidas e garantir resposta mais recente.

### Commit

`fix(calibrations): refresh cache after save to ensure latest calibration returned`

---

## Issue 4 – Falha de Injeção no Cálculo de Risco Salino (`POST /salinity/assess`)

### Resumo

Erro 500 devido à ausência de binding para `OceanDriftRepositoryInterface`.

### Causa Raiz

Falta de registro do binding no Service Provider.

### Estratégia Proposta

Registrar o binding da interface para a implementação concreta no container.

### Passos Concretos

1. Criar ou editar `RepositoryServiceProvider`.
2. Adicionar `$this->app->bind(OceanDriftRepositoryInterface::class, OceanDriftRepository::class)`.
3. Garantir que o Provider esteja registrado em `config/app.php`.

### Testes

* **Unit:** `App::bound()` retorna true e `App::make()` resolve corretamente.
* **Feature:** chamada ao endpoint retorna 200.

### Commit

`fix(salinity): register OceanDriftRepositoryInterface binding in RepositoryServiceProvider`

---

## Issue 5 – Duplicação de Lógica na Telemetria (`POST /telemetry/acoustic` & `/optical`)

### Resumo

Código de normalização duplicado e divergente entre serviços.

### Causa Raiz

Regras repetidas em ambos os Services.

### Estratégia Proposta

Extrair lógica comum para uma **classe compartilhada** (`TelemetryNormalizer`) usada pelos dois tipos.

### Passos Concretos

1. Criar `App\\Services\\Telemetry\\TelemetryNormalizer`.
2. Refatorar `AcousticTelemetryService` e `OpticalTelemetryService` para usarem o normalizador.
3. Se houver diferenças, usar Strategy Pattern para comportamentos específicos.

### Testes

* **Unit:** `TelemetryNormalizerTest` cobrindo casos normais e limites.
* **Feature:** garantir consistência das respostas.

### Commit

`refactor(telemetry): extract TelemetryNormalizer and reuse in acoustic/optical services`

---

## Issue 6 – Arquitetura Rígida de Alertas (`POST /alerts/dispatch`)

### Resumo

Novos canais não podem ser adicionados sem editar o código principal.

### Causa Raiz

Implementação fixa com condicionais em vez de abstrações.

### Estratégia Proposta

Adotar **Adapter Pattern** para canais de alerta (Email, Slack, SMS, Webhook, etc.).

### Passos Concretos

1. Criar interface `AlertChannelInterface` com método `send(AlertDTO $alert)`.
2. Criar `AlertChannelResolver` para mapear e resolver adapters registrados.
3. Implementar adapters concretos e um `NullAdapter` (fallback).
4. Adicionar Provider para registrar adapters disponíveis.

### Testes

* **Unit:** `EmailAdapterTest`, `SlackAdapterTest`, `FakeAdapterTest`.
* **Feature:** `test_alert_dispatch_triggers_registered_adapters`.

### Validação

Adicionar canal custom fake e garantir que o dispatcher o utilize sem alterações no código principal.

### Commit

`feat(alerts): implement Adapter pattern and AlertChannelResolver for extensible channels`

---

## Observações Gerais

* Todas as correções seguirão **arquitetura limpa** (Controller → Service → Resource).
* Padrões seguidos: **SOLID**, **PSR-12**, **Dependency Injection**, **Design Patterns (Strategy, Adapter, Factory)**.
* Testes serão estruturados em **Feature** e **Unit**, com cobertura para cada correção.
* Cada issue terá commits isolados e documentados no PR.

---

**Autor:** Gerlisson Paulino
**Data:** Outubro de 2025
**Propósito:** Documento de entrega e planejamento técnico para o teste de Desenvolvedor PHP Laravel Sênior.