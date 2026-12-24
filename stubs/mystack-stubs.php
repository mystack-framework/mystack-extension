<?php
/**
 * MyStack Framework IDE stubs.
 * Generated from executable library source by scripts/sync-framework.php.
 * IDE metadata only; never require this file at application runtime.
 */

/** Source: library/library.php */
class DIR {
    /** Initializes the DIR class with root directory and base URL. */
    public static function initialize(array $options = []) {}
    /** Gets the absolute filesystem path for a given resource using colon notation. */
    public static function path($key) {}
    /** Gets the full web URL for a given resource using colon notation. */
    public static function link($key, $cacheBust = false) {}
    /** Gets the raw content of a given resource using colon notation. */
    public static function raw($key) {}
    /** Safely requires a PHP file and passes data to it. */
    public static function secureRequire($key, array $data = []) {}
    /** Returns the detected or set project root directory. */
    public static function getRootDir() {}
    /** Returns the detected or set project base URL. */
    public static function getBaseUrl() {}
}

/** Source: library/library.php */
class Importer {
    /** Gets the single instance of the Importer. */
    public static function getInstance(): self {}
    /** Sets the variables from the caller's context (e.g., from the router). */
    public function setContext(array $vars): void {}
    /** Clears the context to prevent data leaks. */
    public function clearContext(): void {}
    /** The main method to load files, replacing the old import() function. */
    public function load(...$args) {}
}

/** Source: library/PHAI.php */
class PHAI {
    /** Sets AI provider accounts. */
    public static function setAccounts(array $accounts) {}
    /** Adds a single provider account or OpenAI-compatible custom endpoint. */
    public static function addAccount(string $provider, array|string $config): void {}
    /** Sets AI provider priority order. */
    public static function setPriority(array $priority) {}
    /** Sets AI models for providers. */
    public static function setModels(array $models) {}
    /** Sets the default timeout for AI requests. */
    public static function setTimeout(int $seconds) {}
    /** Sets cooldown duration (seconds) for rate-limited/failing accounts in PHLS/memory. */
    public static function setCooldown(int $seconds): void {}
    /** Sets a graceful fallback text or callable returned when all providers fail. */
    public static function setFallback(mixed $fallback): void {}
    /** Gets models for a specific provider, or all provider models when omitted. */
    public static function getModels(?string $provider = NULL) {}
    /** Clears any cached provider/account rate-limit cooldowns. */
    public static function clearCooldowns(): void {}
    /** Registers a bridge process and its pipes. */
    public static function registerBridgeProcess($key, $process, $pipes) {}
    /** Gets a registered bridge process. */
    public static function getBridgeProcess($key) {}
    /** Cleans up all registered bridge processes. */
    public static function cleanup() {}
    /** AI API SERVE (Universal Compatibility Bridge) */
    public static function serve(string $prefix = '/v1', ?string $apiKey = NULL) {}
    public static function clusterAPI(string $path = '/v1/chat/completions', ?string $apiKey = NULL) {}
    public static function isAccountInCooldown(string $provider, string $apiKey, string $baseUrl = ''): bool {}
    public static function markAccountCooldown(string $provider, string $apiKey, string $baseUrl = '', ?int $seconds = NULL): void {}
    public static function cluster(mixed $input, array $options = []) {}
    /** Enables or disables automatic local PHAI_Local engine fallback when external AI providers fail or are unconfigured. */
    public static function useLocalFallback(bool $enabled = true, string $namespace = 'default'): void {}
    /** Returns an independent offline local AI/NLP/ML engine instance (zero external LLM, zero heavy hardware). */
    public static function local(string $namespace = 'default', ?string $dbPath = NULL): \PHAI_Local {}
    /** Render a customizable, multi-usage offline AI widget (Chat, RAG, KG, Summarize, Analyze) */
    public static function localWidget(array $options = []): string {}
    /** Register customizable, multi-usage PHAI_Local routes (UI + /ask + /feedback + /reset + /stats) */
    public static function localRoutes(string $prefix = '/ai', array $options = []): void {}
    /** Direct chat completion helper returning the full response payload. */
    public static function chat(mixed $messages, array $options = []): array {}
    /** Real-time token streaming helper across OpenAI-compatible SSE, Anthropic & Gemini (falls back cleanly to chunked cluster/local output). */
    public static function stream(mixed $input, callable $onDelta, array $options = []): array {}
    /** Generate dense normalized vector embeddings offline (PHAI_Local 64-dim LSA/TF-IDF) or via cloud Embeddings API. */
    public static function embed(array|string $input, array $options = []): array {}
    public static function cosineSimilarity(array $a, array $b): float {}
    /** Direct text prompt helper returning assistant text (or fallback string on failure). */
    public static function ask(mixed $input, array $options = []): string {}
    /** Structured JSON helper that parses JSON object/array from the model response. */
    public static function json(mixed $input, array $options = []): ?array {}
    public static function getInstance(): \PHAI {}
    /** Return read-only snapshot of registered MCP tools, prompts, resources & aliases. */
    public static function registeredMcp(): array {}
    public static function routes(string $path = '/mcp') {}
    public static function tool(string $name, string $description, callable|array $schema = [], mixed $handler = NULL): \PhaiBuilder {}
    public static function prompt(string $name, string $description = '', array $arguments = [], mixed $handler = NULL): \PhaiBuilder {}
    public static function resource(string $uri, string $name, string $description, mixed $handler): \PhaiBuilder {}
    public static function resourceTemplate(string $uriTemplate, string $name, string $description, mixed $handler): \PhaiBuilder {}
    public static function alias(string $customAlias, string $targetMethod) {}
    public static function middleware(callable $middleware) {}
    public function handleRequest($data) {}
    public static function isSafeRemoteUrl(string $url, bool $allowPrivate = false, array $allowedHosts = []): bool {}
    public static function bridge(string $target, string $method, array $params = [], $options = []) {}
    /** Handle DevTools AI Studio AJAX actions (phai_*). Debug-mode protected. */
    public static function studioHandler(array $input = []): array {}
    /** Render the Neuro-Symbolic AI Studio HTML UI for DevTools AI tab. */
    public static function studioMarkup(string $dataUrl = ''): string {}
    /** Return scoped CSS for the DevTools AI Studio workspace. */
    public static function studioCss(): string {}
    /** Return self-contained JS controller for the DevTools AI Studio workspace. */
    public static function studioScript(string $dataUrl = ''): string {}
}

/** Source: library/PHAI.php */
class PhaiBuilder {
    public function __construct(array &$reference) {}
    public function middleware(callable $callback): self {}
    public function retries(int $amount): self {}
}

/** Source: library/PHAI.php */
class PhaiMemory {
    public function set(string $key, $value, ?int $expiration = NULL, array $tags = []) {}
    public function remove(string $key) {}
}

/** Source: library/PHAI.php */
class PHAI_AI {
    public static function call(string $provider, mixed $input, string $apiKey, array $options = []) {}
    public static function defaultModelsFor($p): array {}
    public static function streamCall(string $provider, mixed $input, string $apiKey, callable $onDelta, array $options = []): array {}
    public static function embedCall(string $provider, array|string $input, string $apiKey, array $options = []): array {}
}

/** Source: library/PHAI.php */
class PHAI_Local {
    public function __construct(string $namespace = 'default', ?string $dbPath = NULL) {}
    public function reset(): self {}
    public static function normalizeDigits(string $text): string {}
    public static function fstNormalize(string $text): string {}
    /** Return tiered Top 100+ language registry metadata supported across PHAI_Local. */
    public static function languageRegistry(): array {}
    public static function foldLatinDiacritics(string $text): string {}
    public static function normalizeText(string $text): string {}
    public static function jaroWinkler(string $a, string $b): float {}
    public static function damerauLevenshtein(string $a, string $b): int {}
    public static function lcsSimilarity(string $a, string $b): float {}
    /** Soundex + Metaphone-style Latin & Banglish phonetic root folding. */
    public static function phoneticKey(string $word): string {}
    public static function detectLanguageInfo(string $text): array {}
    public static function sentences(string $text): array {}
    public static function tokenize(string $text): array {}
    /** Split joined compound words (camelCase, snake/kebab, or joined Banglish/English/Bengali stems) */
    public static function splitCompoundWord(string $word): array {}
    /** Parse negation, contrast, and exclusion scopes in Bengali, Banglish, and English. */
    public static function parseNegationScope(string $text): array {}
    public static function stemToken(string $tok): string {}
    public function addPattern(string $pattern, string $target, string $category = 'trigger', array $payload = []): self {}
    public function addPatterns(array $items): self {}
    /** Multi-pattern Aho-Corasick scan in O(n + m + z) verifying word boundaries. */
    public function ahoCorasickScan(string $text): array {}
    public function addSynonyms(array $groups): self {}
    public function train(array $dataset, bool $retrainModel = true): self {}
    public function addExample(string $label, string $text, bool $retrainModel = true): self {}
    public function feedback(string $text, string $correctLabel, bool $incremental = true): self {}
    /** Online Passive-Aggressive (PA-I) incremental update without full dataset retrain. */
    public function learnIncremental(string $text, string $label): self {}
    /** List ambiguous/unknown queries queued for Active Learning review. */
    public function reviewQueue(string $status = 'pending', int $limit = 50): array {}
    /** Resolve a queued Active Learning item and optionally apply incremental learning. */
    public function resolveReview(int $id, string $correctLabel, bool $learn = true): bool {}
    /** Public offline 64-dim dense normalized embedding vector for semantic similarity & search. */
    public function embedVector(string $text): array {}
    /** Unsupervised Byte-Pair Encoding (BPE) subword learner trained purely on the namespace corpus. */
    public function trainBpeFromCorpus(int $maxMerges = 80): array {}
    /** Segment an unseen or compound word using corpus-learned BPE merges. */
    public function bpeSegment(string $word): array {}
    /** Unsupervised Intent & Topic Discovery via Spherical K-Means over embeddings + TF-IDF keyword labeling. */
    public function discoverTopics(array $unlabeledTexts = [], int $k = 0): array {}
    /** Record Contextual Bandit (UCB1) reward for an answer expert ('intent', 'knowledge_graph', 'knowledge', 'pcfg_synthesis', 'episodic_memory'). */
    public function recordExpertFeedback(string $expert, float $reward): array {}
    /** / */
    public function getBanditStats(): array {}
    /** Induce natural-language sentence templates per predicate directly from uploaded documents. */
    public function induceTemplatesFromDocs(): array {}
    /** Automatically sweep confidence thresholds on namespace samples to maximize F1 and store optimal_threshold. */
    public function autoTuneThreshold(): float {}
    public function getOptimalThreshold(): float {}
    /** Autonomous "Sleep" Memory Consolidation: */
    public function consolidate(int $maxEpisodicAgeDays = 7, bool $autoTrainTopics = false): array {}
    /** Schedule periodic autonomous memory consolidation via PHWK cron when available. */
    public static function scheduleConsolidation(string $cron = '0 3 * * *', string $namespace = 'default'): bool {}
    public function fit(): self {}
    /** Execute strict 5-layer neuro-symbolic inference with Layer 4 anti-hallucination safety lock (>= 0.85). */
    public function predict(string $text, float $threshold = self::SAFETY_THRESHOLD, bool $withTrace = false): array {}
    /** Lightweight HMM + Viterbi Sequence POS Tagger across Unicode scripts. */
    public function posTag(string $text): array {}
    public function addEntity(string $name, array $valuesOrAliases, string $mode = 'fuzzy'): self {}
    public function extractEntities(string $text): array {}
    public function analyze(string $text): array {}
    /** Extract structured (subject, predicate, object) relation triples from natural EN/BN/Banglish text. */
    public function extractRelations(string $text): array {}
    /** Configure a runtime persona for PHAI_Local responses in the current namespace. */
    public function setPersona(array|string $persona): self {}
    public function getPersona(): array {}
    /** Configure default-ON cognitive & affective engines (emotion, preferences, decision, decoder, situation, deep_analysis). */
    public function setCognitiveConfig(array $options): self {}
    /** / */
    public function getCognitiveConfig(): array {}
    /** Analyze multi-axis affect (joy, love, anger, hurt/oviman, sadness, calm) and PAD scores without hardcoded replies. */
    public static function analyzeEmotion(string $text): array {}
    /** Update & persist decaying emotional state for a session. */
    public function updateEmotionalState(string $sessionId, string $message): array {}
    public function getEmotionalState(string $sessionId = 'default'): array {}
    /** Dynamically learn user/project likes & dislikes from natural text into persistent memory. */
    public function learnPreferences(string $sessionId, string $message): array {}
    /** / */
    public function getPreferences(string $sessionId = 'default'): array {}
    /** Situational & real-time environmental context (time-of-day, timezone, session turn, emotion, web status). */
    public function getSituationalContext(string $sessionId = 'default'): array {}
    /** Intelligent multilingual, structural & noisy-token decoder (character n-gram + phonetic + script detection). */
    public function intelligentDecode(string $text): array {}
    /** Evaluate good/bad, right/wrong, safety, and multi-criteria decisions without hardcoded answers. */
    public function evaluateEthicsAndValues(string $proposition, string $sessionId = 'default'): array {}
    /** Multi-criteria decision maker comparing options ("A vs B", "should I ...") using utility, ethics, KG & preferences. */
    public function makeDecision(string $query, string $sessionId = 'default'): array {}
    /** Multi-dimensional Deep Analysis Engine (KG + FTS5 + PPMI associations + AST + Risk/Value + Real-Time Web). */
    public function deepAnalyze(string $topicOrInput, string $sessionId = 'default'): array {}
    /** Register a deterministic Horn-clause / causal logic rule ("if A then B" / "A => B") for multi-hop inference. */
    public function addLogicRule(string $antecedent, string $consequent): self {}
    /** Forward-chaining multi-step logical inference (up to 5 hops) over registered rules & KG triples. */
    public function inferLogic(string $premise, int $maxHops = 5): array {}
    /** Autonomous Goal & Multi-Step Task Planner (decomposes goal into ordered executable steps). */
    public function planGoal(string $goal, string $sessionId = 'default'): array {}
    /** Set natural-language or structured system instructions that govern reply() rules, format, length, and guards. */
    public function setInstructions(array|string $instructions): self {}
    public function getInstructions(): array {}
    /** Configure an optional shared fallback namespace (e.g. 'global') used when the current namespace has no confident answer. */
    public function setFallbackNamespace(?string $namespace): self {}
    public function getFallbackNamespace(): ?string {}
    public function setAutoFallback(bool $enabled = true): self {}
    public function setFactMemory(string $sessionId, string $key, mixed $value): void {}
    public function getFactMemory(string $sessionId): array {}
    public function rememberEpisode(string $sessionId, string $role, string $content, array $entities = []): void {}
    public function resolveCoreferences(string $text, string $sessionId): string {}
    public function recallEpisodic(string $sessionId, string $query, int $limit = 4): array {}
    public function ingestLongDocument(string $title, string $text, string $sessionId = 'global', int $chunkWords = 180): int {}
    public function registerTool(string $name, array $schema, callable $handler): self {}
    public function saveAction(string $name, string $kind, array $config): self {}
    public function listActions(): array {}
    public function deleteAction(string $name): int {}
    public function listRegisteredTools(): array {}
    /** Execute either a runtime PHP registeredTool() or a persisted dynamic_actions rule (db_lookup/mcp/api/framework). */
    public function executeDynamicTool(string $name, array $slots = [], string $rawText = ''): array {}
    public function invokeTool(string $name, array $args = []): array {}
    public function configureBridge(array $options): self {}
    public function callMcp(string $target, string $method, array $params = [], array $options = []): array {}
    public function callApi(string $endpoint, array $payload = [], string $method = 'POST', array $options = []): array {}
    /** Invoke safe read/compute MyStack framework helpers via strict capability allowlist. */
    public function callFramework(string $capability, array $args = []): array {}
    /** Enable or configure autonomous SSRF-safe Web Search & URL Scraping for this namespace. */
    public function setWebAccess(bool $enabled = true, array $options = []): self {}
    /** / */
    public function getWebAccess(): array {}
    /** SSRF-safe HTTPS web page fetcher & HTML-to-clean-text scraper. */
    public function fetchWebPage(string $url, array $options = []): array {}
    /** Scrape a public HTTPS URL and immediately index it into Hybrid RAG + Auto-Mined KG. */
    public function learnFromUrl(string $url, array $options = []): array {}
    /** Zero-API-key SSRF-safe Web Search using public DuckDuckGo Instant Answer & Wikipedia REST APIs. */
    public function webSearch(string $query, int $limit = 4, array $options = []): array {}
    /** Render template placeholders: supports {{var}}, {var}, {$var}, {{$var}}, plus {{var|fallback}} / {$var|fallback}. */
    public static function renderTemplate(string $template, array $vars, bool $htmlEscape = false): string {}
    public function trainIntent(string $label, array $examples, array|string $responses = [], array $options = []): self {}
    /** Multi-step Neuro-Symbolic Thinking Engine: */
    public function think(string $query, string $sessionId = 'default', array $vars = []): array {}
    public function reply(string $message, string $sessionId = 'default', array $vars = [], float $threshold = self::SAFETY_THRESHOLD): array {}
    public function chatRespond(string $message, array $options = []): ?array {}
    public function addFact(string $subject, string $predicate, string $object, array $meta = []): self {}
    public function addFacts(array $triples): self {}
    public function queryFacts(string $query, array $extraNegated = []): array {}
    public function addGrammarRule(string $lhs, array $rhs, float $weight = 1.0): self {}
    public function trainText(string $corpus, int $maxOrder = 4): self {}
    /** Modified Kneser-Ney (4->3->2->1) + Beam Search (width=5) + POS grammatical constraint generator. */
    public function generate(string $seed = '', array $options = []): string {}
    /** Modified Kneser-Ney + Beam Search (width=5) generator with optional candidate & step trace. */
    public function generateWithTrace(string $seed = '', array $options = []): array {}
    /** Divergent Brainstorming & Conceptual Blending Engine (PPMI-64 + KG + FTS5 + Preferences + Web). */
    public function brainstorm(string $topic, array $options = []): array {}
    /** Multi-Format Creative Composer with Novelty + Coherence + Preference Ranking. */
    public function composeCreative(string $prompt, array $options = []): array {}
    /** Automatically extract (Subject, Predicate, Object) KG triples from uploaded documents or articles. */
    public function extractAndStoreAutoFacts(string $title, string $content): int {}
    public function addKnowledge(string $title, string $content, array $meta = [], bool $autoMine = true): int {}
    public function searchKnowledge(string $query, int $limit = 3): array {}
    public function askKnowledge(string $question): ?array {}
    /** Parses PHP code into a structured Token-AST summary with cyclomatic complexity and static security findings. */
    public static function analyzePhpAst(string $code): array {}
    /** AlphaEvolve Symbolic Regression: evolves expression trees via Genetic Programming, */
    public function evolveFormula(array $points, array $options = []): array {}
    /** AlphaEvolve Parameter & Heuristic Optimizer against any deterministic fitness callback. */
    public function evolveParams(array $paramSpace, callable $fitnessFn, array $options = []): array {}
    /** Self-Evolving PHAI_Local threshold & calibration optimizer using validation samples. */
    public function evolveModel(array $validationSamples = [], array $options = []): array {}
    public function summarize(string $text, int $maxSentences = 3): string {}
    public function evaluate(array $testSamples, float $threshold = self::SAFETY_THRESHOLD): array {}
    public function crossValidate(int $folds = 5, float $threshold = self::SAFETY_THRESHOLD): array {}
    public function stats(): array {}
    /** Full 5-layer Neuro-Symbolic pipeline trace + Layer 5 dry-run/reply inspection for visualization & debugging. */
    public function inspectPipeline(string $text, string $sessionId = 'default', float $threshold = self::SAFETY_THRESHOLD, bool $recordMemory = false): array {}
    /** List all namespaces stored inside the unified .mystack/phai-model.sqlite model DB. */
    public static function listNamespaces(?string $dbPath = NULL, ?string $activeNs = NULL): array {}
    /** Query & paginate namespace records for Studio Data Browser. */
    public function studioList(string $kind, string $search = '', int $limit = 60, int $offset = 0): array {}
    /** Delete a single record from a namespace table and keep classifier/FTS indexes synchronized. */
    public function studioDeleteItem(string $kind, string $key): array {}
    /** Export complete namespace training bundle & memory as portable JSON-serializable array. */
    public function studioExport(): array {}
    /** Reset entire namespace or targeted memory scope cleanly. */
    public function studioReset(string $scope = 'all'): array {}
}

/** Source: library/PHAI.php */
class PHAI_Studio {
    public static function handle(array $input = []): array {}
    public static function markup(string $dataUrl = ''): string {}
    public static function css(): string {}
    public static function script(string $dataUrl = ''): string {}
}

/** Source: library/PHAP.php */
class PHAP {
    /** MASTER API METHOD (Positional - The Easiest Way) */
    public static function api(string $signature, mixed $middleware = false, array $rules = [], mixed $logic = NULL, string $msg = 'Success'): void {}
    /** PHAP::all('users') -> Returns paginated list */
    public static function all(string $table, array $where = [], int $limit = 15): void {}
    /** PHAP::get('users', 5) -> Returns single item */
    public static function get(string $table, mixed $id, string $col = 'id'): void {}
    /** PHAP::add('users', ['email' => 'required|email']) -> Inserts data */
    public static function add(string $table, array $rules = [], string $msg = 'Record created'): void {}
    /** PHAP::up('users', 5, ['name' => 'required']) -> Updates data */
    public static function up(string $table, mixed $id, array $rules = [], string $col = 'id'): void {}
    /** PHAP::rm('users', 5) -> Deletes data */
    public static function rm(string $table, mixed $id, string $col = 'id'): void {}
    /** A-Z API EXECUTION ENGINE */
    public static function run(callable $logic, array $rules = [], string $successMsg = 'Action Successful'): void {}
    /** Universal Input Handler (JSON, POST, GET, Route Params) */
    public static function input(?string $key = NULL, mixed $default = NULL, bool $escapeStrings = false): mixed {}
    /** Smart Resource Transformer */
    public static function resource(mixed $data, ?callable $callback = NULL): mixed {}
    /** Quick Success Response (200 OK) */
    public static function ok(mixed $data = [], string $msg = 'Success'): void {}
    /** Quick Failure Response */
    public static function fail(string $msg = 'Action Failed', int $code = 400): void {}
    /** Auto-Validate Request and Exit on Failure */
    public static function valid(array $rules, array $customData = []): array {}
    /** Smart Database Pagination Response */
    public static function page(string $table, array $where = [], int $limit = 15, ?callable $callback = NULL): void {}
    /** Quick Auth Check (Returns user data or fails) */
    public static function auth(string $table = 'users'): array {}
    /** Standardized JSON Response */
    public static function send(mixed $data = [], string $message = 'Success', int $code = 200, bool $status = true): void {}
    /** Transforms a single item. */
    public static function item(mixed $data, ?callable $callback = NULL): array {}
    /** Transforms a collection of items. */
    public static function collection(array $data, ?callable $callback = NULL): array {}
    /** Cleans sensitive fields from data. */
    public static function clean(mixed $data, array $extraFields = []): mixed {}
}

/** Source: library/PHAU.php */
class PHAU {
    /** Registers identity library routes and JS. */
    public static function identityLib($url = '/identity-lib', array $options = []) {}
    public static function make(string $table, array $dbMap = [], array $inputData = [], array $options = []): array {}
    public static function check(string $table, array|string $tokenCol = 'token', ?string $inputToken = NULL, ?string $identyCol = NULL): array {}
    public static function verifyMake($account = [], $accountRequired = [], $mode = 'OTP', $length = 24, $digits = 6, $time = 180, $offset = 0, $algo = 'sha1', $from = NULL, $name = NULL, $cc = '', $bcc = '') {}
    public static function verifyCheck($table = NULL, $account = [], $setData = [], $secret = NULL, $code = 400, $mode = 'OTP', $digits = 6, $time = 180, $offset = 0, $algo = 'sha1') {}
    /** List built-in sign-in providers; custom OAuth/OIDC is config-driven. */
    public static function socialProviders(): array {}
    /** Generate Provider Login URL */
    public static function socialUrl(string $provider, array $config): array {}
    /** UNIVERSAL ROUTER CALLBACK (`/callback`) */
    public static function listenCallback(string $route, array $configs, callable $onSuccess) {}
    /** Store an authenticated user in PHSE session while stripping secret fields. */
    public static function loginSession(array $user, string $sessionKey = 'auth_user', bool $regenerate = true): array {}
    /** Return the currently authenticated user from PHSE session or Bearer JWT. */
    public static function currentUser(string $sessionKey = 'auth_user'): ?array {}
    /** Clear the authenticated session cleanly and rotate session ID. */
    public static function logoutSession(string $sessionKey = 'auth_user'): void {}
    /** Check whether the current or provided user holds one of the allowed roles. */
    public static function hasRole(array|string $roles, ?array $user = NULL, string $sessionKey = 'auth_user'): bool {}
    /** Built-in PHRO-compatible server-side role/auth middleware closure. */
    public static function roleMiddleware(array|string $allowedRoles = [], array $options = []): callable {}
    /** Canonical RBAC role and permission definitions used by starters & admin UI. */
    public static function roleMatrix(): array {}
}

/** Source: library/PHCD.php */
class PHCD {
    public static function setAuthorize(?callable $callback): void {}
    /** Renders the web UI for interacting with the CDN. */
    public static function renderWebUI(string $apiBase = ''): string {}
    public static function webUI(string $apiBase = '') {}
    /** Handles incoming POST requests related to CDN operations. */
    public static function handleRequest() {}
    /** Retrieves a list of files for specified packages based on their type (JavaScript or CSS). */
    public static function get($package = true, $type = true, $skipPKG = true, $skipFILE = true) {}
    /** Generates HTML <link> or <script> tags for the specified packages and file types. */
    public static function use($package = true, $type = true, $skipPKG = true, $skipFILE = true, $defer = false) {}
}

/** Source: library/PHCO.php */
class PHCO {
    /** http or https */
    public static function isSecure(): bool {}
    /** Get the project-specific base path for cookies */
    public static function path(): string {}
    /** Auto-generate project-specific cookie prefix from PHRO::root() */
    public static function pre(): string {}
    /** Adds a new cookie or updates an existing one. */
    public static function add(string $name, $value, int $expireMinutes = 0): bool {}
    /** Updates a cookie. Since setcookie overwrites, this is an alias for add. */
    public static function update(string $name, $value, int $expireMinutes = 0): bool {}
    /** Removes a cookie ONLY from the current project's path. */
    public static function remove(string $name): bool {}
    /** Retrieves the ACTUAL value of the cookie. */
    public static function get(string $name) {}
    /** Checks if a cookie exists. */
    public static function exists(string $name): bool {}
    /** Checks if a cookie has theoretically expired based on stored metadata. */
    public static function expired(string $name): bool {}
    /** Checks if a cookie is active. */
    public static function active(string $name): bool {}
    /** Retrieves remaining seconds until expiration. */
    public static function getExpiredDetails(string $name): ?int {}
    /** Forces a cookie to expire immediately. */
    public static function makeExpired(string $name): bool {}
    /** Retrieves all cookies (decoded values). */
    public static function getAll(): array {}
}

/** Source: library/PHCS.php */
class PHCS {
    public function __construct(array $customConfig = []) {}
    public static function config(array $config): void {}
    public static function HTML(string $htmlContent): void {}
    public function addHtml(string $htmlContent): self {}
    public static function CSS(string $cssContent): void {}
    public function addCss(string $cssContent): self {}
    public static function process(string $content, string $type = 'html'): string {}
    public static function build(bool $modular = false): string {}
    public function registerUtilityHandler(string $pattern, callable|string $handlerMethod, int $priority = 0): void {}
    public function processHtml(string $html): string {}
    public function processCss(string $cssContent): string {}
    public function generateCss(array $classes): string {}
    public function buildCss(bool $modular = false): string {}
}

/** Source: library/PHDB.php */
class PHDB {
    /** Enable or disable opt-in automatic created_at / updated_at timestamps on insert/update. */
    public static function timestamps(bool $enabled = true): void {}
    /** Enable or disable in-memory query profiling & logging. */
    public static function enableQueryLog(bool $enabled = true): void {}
    /** Return recorded query log entries (SQL, timing in ms, driver, status). */
    public static function getQueryLog(): array {}
    /** Clear recorded query log entries. */
    public static function flushQueryLog(): void {}
    /** Retrieve the last error message encountered. */
    public static function error() {}
    /** Get the ID generated from the last INSERT query. */
    public static function id() {}
    /** Get the number of affected rows in the last query. */
    public static function affected() {}
    /** Performs a read-only database availability check without creating or */
    public static function checker(): array {}
    /** Connect to the database. */
    public static function connect() {}
    /** Disconnect from the database. */
    public static function disconnect() {}
    public static function querySystem(string $query, array $params = []) {}
    /** The Ultimate Auto-Healing, Bulletproof Query Executor. */
    public static function query(string $query, array $params = [], bool $single = false) {}
    /** Stream a database result one row at a time without buffering the full */
    public static function fast(string $query, array $params = [], array|string $columns = '*'): \Generator {}
    /** Execute a SELECT and return its first row, or null when no row matches. */
    public static function first(string $query, array $params = []): ?array {}
    /** Execute a SELECT and return the first value from its first row. */
    public static function scalar(string $query, array $params = []): mixed {}
    /** Smart Save: Insert, Update, or Skip. */
    public static function save(string $table, array $data, mixed $uniqueKeys = NULL) {}
    /** Insert a record into the database. */
    public static function insert(string $table, array $data, bool $overwrite = false) {}
    /** Insert multiple records in a single query with optional overwrite */
    public static function batchInsert(string $table, array $data, bool $overwrite = false) {}
    /** Update records in the database based on specified conditions. */
    public static function update(string $table, array $data, array $where = []) {}
    /** Delete records from the database based on specified conditions. */
    public static function delete(string $table, array $where = [], bool $allow_all = false) {}
    /** Select records from the database based on specified conditions. */
    public static function select(string $table, string $columns = '*', array $where = [], ?int $limit = NULL, ?int $offset = NULL, ?string $orderBy = NULL, ?string $groupBy = NULL, ?array $joins = NULL, bool $distinct = false) {}
    /** Find a record by its primary key (ID). */
    public static function find(string $table, $id, string $columns = '*') {}
    /** Perform a specific selection from the database. */
    public static function specificSelect(string $query, array $params = []) {}
    /** Get a single value from the database. */
    public static function getValue(string $table, string $column, array $where = []) {}
    /** Get a specific value from the database. */
    public static function getSpecificValue(string $query, array $params = []) {}
    /** Create a database manually (Utility function). */
    public static function addDB(string $dbname, string $collation = 'utf8mb4_unicode_ci') {}
    /** Create or fully synchronize a table from one schema definition. */
    public static function createTable(string $table_name, array $columns, mixed $sync = true) {}
    /** Drop a table from the database. */
    public static function dropTable(string $table_name) {}
    /** Alter a table in the database. */
    public static function alterTable(string $table_name, array $changes) {}
    /** Truncate a table in the database. */
    public static function truncateTable(string $table_name) {}
    /** Find records in the database based on specific conditions. */
    public static function findBy(string $table, string $columns = '*', array $conditions = [], ?int $limit = NULL, ?int $offset = NULL) {}
    /** Search records in the database based on specified conditions. */
    public static function search(string $table, string $columns = '*', array|string $conditions = [], ?int $limit = NULL, ?int $offset = NULL, ?string $orderBy = NULL, ?string $groupBy = NULL, ?array $joins = NULL) {}
    /** Get the available columns from a specified table in the database. */
    public static function columns(string $table, array|string|null $filter = NULL, array|string|null $skip = NULL) {}
    /** Delete records from the database based on specific conditions. */
    public static function deleteBy(string $table, array $conditions) {}
    /** Paginate results with total count information */
    public static function paginate(string $table, string $columns = '*', array $where = [], int $page = 1, int $per_page = 10) {}
    /** Get sum of a column safely. */
    public static function sum(string $table, string $column, array $where = []) {}
    /** Get average of a column safely. */
    public static function avg(string $table, string $column, array $where = []) {}
    /** Get maximum value of a column safely. */
    public static function max(string $table, string $column, array $where = []) {}
    /** Get minimum value of a column safely. */
    public static function min(string $table, string $column, array $where = []) {}
    /** Count records safely. */
    public static function count(string $table, array|string|null $column = NULL, ?array $conditions = NULL): int {}
    /** Check if a record exists in the database. */
    public static function exists(string $table, array $where = []) {}
    /** Serving JSON API responses instantly with Smart Pagination & Formatting. */
    public static function api(string $table, array|string $columns = '*', array $where = [], array $options = [], bool $return = false) {}
    /** Execute operations within a database transaction. */
    public static function transaction(callable $callback) {}
    public static function clean(string $table, array $options = []) {}
    /** Universal array/JSON/serialized/list management wrapper. */
    public static function array(string|bool $action, string $table, string $column, array $where, ...$args): mixed {}
    /** Gets a value from a column containing array-like data. */
    public static function array_get(string $table, string $column, array $where, $key = NULL, $default = NULL) {}
    /** Sets a value in a column containing array-like data. */
    public static function array_set(string $table, string $column, array $where, $key = NULL, $value = NULL, bool $force = false) {}
    /** Helper method to get primary key column name */
    public static function primaryKey(string $table): string {}
    /** Close the database connection. */
    public static function close() {}
    /** Start a fluent, prepared Query Builder on any table across mysqli/sqlite/pgsql. */
    public static function table(string $table): \PHDB_Query {}
    /** Quote a single identifier or table.column expression safely for the active driver. */
    public static function quoteName(string $identifier): string {}
    /** Register a relation on a table for eager loading via with() / loadRelations(). */
    public static function relate(string $table, string $relation, array $spec): void {}
    public static function hasOne(string $table, string $relation, string $relatedTable, ?string $foreignKey = NULL, string $localKey = 'id'): void {}
    public static function hasMany(string $table, string $relation, string $relatedTable, ?string $foreignKey = NULL, string $localKey = 'id'): void {}
    public static function belongsTo(string $table, string $relation, string $relatedTable, ?string $foreignKey = NULL, string $ownerKey = 'id'): void {}
    public static function belongsToMany(string $table, string $relation, string $relatedTable, string $pivotTable, ?string $pivotLocalKey = NULL, ?string $pivotForeignKey = NULL, string $localKey = 'id', string $relatedKey = 'id'): void {}
    public static function clearRelations(): void {}
    /** List database tables across mysqli, sqlite, and pgsql in normalized form. */
    public static function tables(): array {}
    /** Inspect table indexes across mysqli, sqlite, and pgsql. */
    public static function indexes(string $table): array {}
    /** Create a single or composite index (optionally unique) across mysqli/sqlite/pgsql. */
    public static function createIndex(string $table, array|string $columns, ?string $indexName = NULL, bool $unique = false): bool {}
    /** Drop an index cleanly across mysqli, sqlite, and pgsql. */
    public static function dropIndex(string $table, string $indexName): bool {}
    /** Atomically increment a numeric column for matching rows. */
    public static function increment(string $table, string $column, int|float $amount = 1, array $where = [], array $extra = []): bool {}
    /** Atomically decrement a numeric column for matching rows. */
    public static function decrement(string $table, string $column, int|float $amount = 1, array $where = [], array $extra = []): bool {}
    /** Soft-delete matching rows by setting a nullable timestamp column (default: deleted_at). */
    public static function softDelete(string $table, array $where, string $column = 'deleted_at'): bool {}
    /** Restore soft-deleted rows by clearing the deleted_at timestamp column to NULL. */
    public static function restore(string $table, array $where, string $column = 'deleted_at'): bool {}
    /** Batch eager-load registered relations onto a result set (supports nested 'posts.comments' dot chains). */
    public static function loadRelations(string $table, array $rows, array $relations): array {}
    /** Inspect table schema differences safely without modifying tables or data. */
    public static function diffSchema(string $table, array $columns): array {}
    /** Non-destructive schema synchronization: creates missing table or adds missing */
    public static function syncSafe(string $table, array $columns, bool $allowDrop = false): array {}
    /** List tracked schema migrations applied through PHDB::applyMigration(). */
    public static function appliedMigrations(): array {}
    /** Apply a named migration once inside a transaction if not already recorded. */
    public static function applyMigration(string $name, callable $up): array {}
    /** Roll back a previously applied migration cleanly using its down callback. */
    public static function rollbackMigration(string $name, callable $down): array {}
    /** Handle DevTools Data Studio AJAX actions (phdb_*). Debug-mode protected. */
    public static function studioHandler(array $input = []): array {}
    /** Render the Enterprise Data Studio HTML UI for DevTools Data tab. */
    public static function studioMarkup(string $dataUrl = ''): string {}
    /** Return scoped CSS for the DevTools Data Studio workspace. */
    public static function studioCss(): string {}
    /** Return self-contained JS controller for the DevTools Data Studio workspace. */
    public static function studioScript(string $dataUrl = ''): string {}
}

/** Source: library/PHDB.php */
class PHDB_Driver {
    public function name(): string {}
    public function isAvailable(): bool {}
    public function connect(array $config): void {}
    public function isConnected(): bool {}
    public function disconnect(): void {}
    public function run(string $sql, array $params = []): \PHDB_Result {}
    public function stream(string $sql, array $params = []): \Generator {}
    public function quoteIdentifier(string $name): string {}
    public function tableExists(string $table): bool {}
    public function columns(string $table): array {}
    public function primaryKey(string $table): string {}
    public function uniqueConstraints(string $table): array {}
    public function normalizeColumn(string $mysqlDefinition): string {}
    public function createTableSql(string $table, array $definitions): string {}
    public function begin(): void {}
    public function commit(): void {}
    public function rollback(): void {}
    public function probe(array $config): array {}
    public function fullTextCondition(array $quotedColumns, string $query): array {}
}

/** Source: library/PHDB.php */
class PHDB_PgsqlDriver {
    public function name(): string {}
    public function isAvailable(): bool {}
    public function connect(array $config): void {}
    public function isConnected(): bool {}
    public function disconnect(): void {}
    public function run(string $sql, array $params = []): \PHDB_Result {}
    public function stream(string $sql, array $params = []): \Generator {}
    public function quoteIdentifier(string $name): string {}
    public function tableExists(string $table): bool {}
    public function columns(string $table): array {}
    public function primaryKey(string $table): string {}
    public function uniqueConstraints(string $table): array {}
    public function normalizeColumn(string $mysqlDefinition): string {}
    public function createTableSql(string $table, array $definitions): string {}
    public function begin(): void {}
    public function commit(): void {}
    public function rollback(): void {}
    public function probe(array $config): array {}
    public function fullTextCondition(array $quotedColumns, string $query): array {}
}

/** Source: library/PHDB.php */
class PHDB_Query {
    public function __construct(string $table) {}
    public function select(array|string $columns = '*'): self {}
    public function distinct(bool $enabled = true): self {}
    public function where(string $column, mixed $operatorOrValue, mixed $value = NULL): self {}
    public function orWhere(string $column, mixed $operatorOrValue, mixed $value = NULL): self {}
    public function whereIn(string $column, array $values, string $boolean = 'AND', bool $notIn = false): self {}
    public function whereNotIn(string $column, array $values): self {}
    public function orWhereIn(string $column, array $values): self {}
    public function whereBetween(string $column, mixed $min, mixed $max, string $boolean = 'AND', bool $not = false): self {}
    public function whereNull(string $column, bool $notNull = false): self {}
    public function whereNotNull(string $column): self {}
    public function withoutTrashed(string $column = 'deleted_at'): self {}
    public function onlyTrashed(string $column = 'deleted_at'): self {}
    public function whereFullText(array|string $columns, string $query): self {}
    public function whereGroup(callable $callback, string $boolean = 'AND'): self {}
    public function orWhereGroup(callable $callback): self {}
    public function join(string $table, string $first, string $operator, string $second, string $type = 'INNER'): self {}
    public function leftJoin(string $table, string $first, string $operator, string $second): self {}
    public function groupBy(array|string $columns): self {}
    public function having(string $column, mixed $operatorOrValue, mixed $value = NULL): self {}
    public function orderBy(string $column, string $direction = 'ASC'): self {}
    public function limit(int $limit): self {}
    public function offset(int $offset): self {}
    public function with(string ...$relations): self {}
    public function lockForUpdate(): self {}
    public function sharedLock(): self {}
    public function toSql(): array {}
    public function get(): array {}
    public function stream(): \Generator {}
    public function chunk(int $size, callable $callback): int {}
    public function first(): ?array {}
    public function value(string $column, mixed $default = NULL): mixed {}
    public function count(): int {}
    public function exists(): bool {}
    public function paginate(int $page = 1, int $perPage = 15): array {}
    public function insert(array $data): bool {}
    public function upsert(array $data, bool $overwrite = true): bool {}
    public function firstOrCreate(array $where, array $defaults = []): ?array {}
    public function updateOrCreate(array $where, array $values = []): ?array {}
    public function increment(string $column, int|float $amount = 1, array $extra = []): bool {}
    public function decrement(string $column, int|float $amount = 1, array $extra = []): bool {}
    public function update(array $data): bool {}
    public function softDelete(string $column = 'deleted_at'): bool {}
    public function restore(string $column = 'deleted_at'): bool {}
    public function delete(bool $allowAll = false): bool {}
}

/** Source: library/PHDB.php */
class PHDB_Result {
    public function __construct(bool $isSelect, array $rows = [], int $affected = 0, string|int|null $insertId = NULL) {}
}

/** Source: library/PHDB.php */
class PHDB_SqliteDriver {
    public function name(): string {}
    public function isAvailable(): bool {}
    public function connect(array $config): void {}
    public function isConnected(): bool {}
    public function disconnect(): void {}
    public function run(string $sql, array $params = []): \PHDB_Result {}
    public function stream(string $sql, array $params = []): \Generator {}
    public function quoteIdentifier(string $name): string {}
    public function tableExists(string $table): bool {}
    public function columns(string $table): array {}
    public function primaryKey(string $table): string {}
    public function uniqueConstraints(string $table): array {}
    public function normalizeColumn(string $mysqlDefinition): string {}
    public function createTableSql(string $table, array $definitions): string {}
    public function begin(): void {}
    public function commit(): void {}
    public function rollback(): void {}
    public function probe(array $config): array {}
    public function fullTextCondition(array $quotedColumns, string $query): array {}
}

/** Source: library/PHDB.php */
class PHDB_Studio {
    public static function purgeLegacySecretsFile(): void {}
    public static function tempGet(string $key): array {}
    public static function tempSet(string $key, array $value, int $ttlMinutes = 1440): bool {}
    public static function tempClear(string $key): void {}
    public static function displayDbName(string $drv, string $dbname): string {}
    public static function currentConfig(bool $masked = true): array {}
    public static function phpLiteral(string $value): string {}
    /** Intelligently persist active DB config into index.php (Top Priority). */
    public static function syncIndexDbConfig(array $cfg): array {}
    /** Intelligently persist SMTP Mail config into index.php (Top Priority). */
    public static function syncIndexMailConfig(array $mail): array {}
    /** Validate, test live, and persist DB connection (Priority 1: index.php, Temporary fallback: PHLS). */
    public static function saveConnectionConfig(array $input): array {}
    public static function bootRuntime(bool $force = false): void {}
    public static function handle(array $input): array {}
    public static function markup(string $dataUrl = ''): string {}
    public static function css(): string {}
    public static function script(string $dataUrl = ''): string {}
}

/** Source: library/PHDE.php */
class PHDE {
    /** Initializes the error reporting settings. */
    public function __construct($state = false) {}
    /** Enables comprehensive error reporting and sets custom handlers. */
    public static function enableErrorReporting() {}
    /** Disables error reporting and hides all errors. */
    public static function disableErrorReporting() {}
    /** Custom error handler to capture errors into a buffer. */
    public static function customErrorHandler($errno, $errstr, $errfile, $errline) {}
    /** Record a caught Throwable/ParseError into the debug error buffer when debug mode is enabled. */
    public static function captureThrowable(\Throwable $e): void {}
    /** Initialize error reporting settings. */
    public static function debug($state = true) {}
    public static function isDebug(): bool {}
    /** Get collected error messages as a string. */
    public static function errors($state = true) {}
    /** Processes errors from the error buffer and returns a structured array of the errors. */
    public static function errorJSON() {}
    /** Retrieves the content type from HTTP headers. */
    public static function getType() {}
    /** Display captured errors from the error buffer. */
    public static function displayErrors($state = true) {}
    /** Set HTTP response headers for API responses. */
    public static function api($method = 'application/json') {}
    /** Initializes the API testing tool (APIBAR). */
    public static function apibar(bool $allowAuthorizedDevtools = false) {}
    /** Set HTTP response headers for file downloads. */
    public static function file($name, $length) {}
    /** Set memory limit for PHP script. */
    public static function memory($limit) {}
}

/** Source: library/PHED.php */
class PHED {
    /** Encrypts or decrypts the string based on the provided action. */
    public function hide($string, $key, $action) {}
    /** Public interface to encrypt or decrypt a string using the default key. */
    public static function make($string, $action) {}
    /** Evaluates the security score based on key length, algorithm, and integrity measures. */
    public static function score() {}
    /** Updates the default encryption key. */
    public static function key($new_key) {}
}

/** Source: library/PHEM.php */
class PHEM {
    public static function getLog(): array {}
    /** Configure SMTP settings. */
    public static function smtp($smtpHost, $smtpPort, $smtpSecure = 'tls') {}
    /** Configure IMAP settings. */
    public static function imap($imapHost, $imapPort, $imapSecure = '/ssl', $folder = 'INBOX') {}
    /** Configure POP3 settings. */
    public static function pop($popHost, $popPort, $popSecure = '/pop3/ssl', $folder = 'INBOX') {}
    /** Set SMTP login credentials. */
    public static function smtpLogin($username, $password) {}
    /** Set IMAP login credentials. */
    public static function imapLogin($username, $password) {}
    /** Set POP3 login credentials. */
    public static function popLogin($username, $password) {}
    /** Retrieve emails using SMTP settings (alias for IMAP get). */
    public static function smtpGet($filter = 'ALL', $limit = 20) {}
    /** Send an email using IMAP settings (alias for SMTP send). */
    public static function imapSend($from, $name, $to, $cc, $bcc, $subject, $message) {}
    /** Send an email using POP3 settings (alias for SMTP send). */
    public static function popSend($from, $name, $to, $cc, $bcc, $subject, $message) {}
    /** Retrieve emails using IMAP settings (`ext-imap` with automatic native TCP/SSL socket fallback). */
    public static function imapGet($filter = 'ALL', $limit = 20, array $options = []) {}
    /** Retrieve emails using POP3 settings (`ext-imap` or automatic native TCP/SSL socket fallback). */
    public static function popGet($filter = 'ALL', $limit = 20, array $options = []) {}
    /** Quick-send helper matching docblock signature (`PHEM::send($to, $subject, $message, $options)`). */
    public static function send($to, string $subject, string $message, array $options = []): array {}
    /** Send an email using SMTP settings. */
    public static function smtpSend($from, $name, $to, $cc, $bcc, $subject, $message, array $options = []) {}
    /** Test SMTP, IMAP, or POP3 server connectivity & authentication without sending an email. */
    public static function testConnection(string $protocol = 'smtp', array $cfg = []): array {}
    public static function testSmtpConnection(array $cfg = []): array {}
    public static function testImapConnection(array $cfg = []): array {}
    public static function testPopConnection(array $cfg = []): array {}
    /** Render `{{var}}` (HTML-escaped) and optional `{{{raw_var}}}` template placeholders. */
    public static function renderTemplate(string $template, array $vars = [], bool $escapeHtml = true): string {}
    /** Strict heuristic email deliverability & spam risk checker (0-100 score; not live DNS/SpamAssassin). */
    public static function analyzeSpam(string $subject, string $html, array $meta = []): array {}
    /** Display the SMTP log safely as HTML. */
    public static function showLog() {}
    public static function loadSavedProfile(string $protocol = 'all'): array {}
    public static function saveProfiles(array $input): array {}
    public static function saveTemplate(string $name, string $subject, string $html, string $preheader = '', array $blocks = [], string $slug = ''): array {}
    public static function listTemplates(): array {}
    public static function deleteTemplate(string $slug): bool {}
    /** Queue an SMTP email for asynchronous delivery through the local console queue. */
    public static function queue($from, $name, $to, $cc, $bcc, $subject, $message, $delay = 0, $tries = 3, array $options = []) {}
    /** Restore a queued SMTP configuration and deliver one email message. */
    public static function queueSend(array $payload) {}
}

/** Source: library/PHEM.php */
class PHEM_MailQueueHandler {
    public static function handle(array $payload): void {}
}

/** Source: library/PHEM.php */
class PHEM_Studio {
    public static function studioHandler(array $input = []): array {}
    public static function studioMarkup(string $dataUrl = ''): string {}
    public static function studioCss(): string {}
    public static function studioScript(string $dataUrl = ''): string {}
}

/** Source: library/PHEV.php */
class PHEV {
    /** Explicit compatibility switch for hosts that intentionally run a socket loop in a web worker. */
    public static function allowWebWorker(bool $allow = true): void {}
    public static function initialize($path = '/websocket', $address = '0.0.0.0', $port = 8000) {}
    public static function start() {}
    public static function restart() {}
    public static function stop() {}
    public static function running(): bool {}
    public static function clients() {}
    public static function debugClients() {}
    public static function getHandler($message) {}
    public static function handler($requestPath, $action, $handler) {}
    public static function message($clientId, $message) {}
    /** Register an optional external transport (e.g. Redis Pub/Sub) for multi-node broadcasts. */
    public static function setTransport(?\PHEV_Transport $transport): void {}
    /** One-line auto-setup for PHFY (ntfy / Web Push) transport. */
    public static function usePhfy(string $topic = '', string $title = 'MyStack Event', array $options = []): void {}
    /** Poll recent messages from the active PHFY (ntfy.sh) topic on the backend. */
    public static function poll(string $since = '5m'): array {}
    /** One-line auto-setup for Redis Pub/Sub transport. */
    public static function useRedis(string $host = '127.0.0.1', int $port = 6379, string $password = '', string $prefix = 'mystack:phev:', float $timeout = 1.5): void {}
    /** Publish a message to a specific channel via the active transport (and locally if 'broadcast'). */
    public static function publish(string $channel, string $message): void {}
    /** Safe, read-only client configuration exposed to /app.js (never includes secrets). */
    public static function clientConfig(): array {}
    public static function broadcast($message) {}
    public static function disconnect($clientId = NULL) {}
    /** Initialize SSE headers */
    public static function initHeaders() {}
    /** Send data to the client */
    public static function sendSE($data, $event = NULL, $id = NULL) {}
    /** Set a retry interval for the client */
    public static function setRetry($milliseconds) {}
    /** Start streaming data continuously */
    public static function stream(callable $callback, int $interval = 10000) {}
    public static function streamUInew(string $key, int $interval = 10000) {}
    public static function streamUI(string $name = '/streamui', int $interval = 10000) {}
}

/** Source: library/PHEV.php */
class PHEV_PhfyTransport {
    public function __construct(string $topic = 'mystack-events', string $title = 'MyStack Event', array $options = []) {}
    public function getTopic(): string {}
    public function publish(string $channel, string $message): void {}
}

/** Source: library/PHEV.php */
class PHEV_RedisTransport {
    public function __construct(string $host = '127.0.0.1', int $port = 6379, string $password = '', string $prefix = 'mystack:phev:', float $timeout = 1.5) {}
    public function getTopic(): string {}
    public function publish(string $channel, string $message): void {}
}

/** Source: library/PHEV.php */
class PHEV_Transport {
    public function publish(string $channel, string $message): void {}
}

/** Source: library/PHFY.php */
class PHFY {
    public static function configure(array $options = []): array {}
    public static function config(): array {}
    public static function public(string $message, array $options = []): array {}
    public static function private(string $message, array $options = []): array {}
    public static function send(string $message, array $options = []): array {}
    public static function clientConfig(array $context = []): array {}
    public static function webPushCapability(): array {}
    /** Performs an in-memory hosting capability test without storing keys. */
    public static function cryptoCapability(): array {}
    public static function registerRoutes(): void {}
    public static function privateFeed(): void {}
}

/** Source: library/PHJC.php */
class PHJC {
    public static function fastUI(): void {}
    public static function ui(string $type, array $attr = [], string $content = ''): string {}
    public static function icon(string $name, string $style = ''): string {}
    public static function slot(string $name, ?string $content = NULL) {}
    public static function layout(string $title, string $bodyContent): string {}
    /** ক্যাশ পরিষ্কার করার মেথড */
    public static function clearCache(): bool {}
    /** মূল রেন্ডার মেথড */
    public static function view(string $view, array $data = [], ?string $fragment = NULL): string {}
    public static function includeView(string $view, array $data = []): string {}
    public static function startLoop($array): void {}
    public static function currentLoop(): object {}
    public static function endLoop(): void {}
    public static function share($key, $value = NULL): void {}
    public static function directive(string $name, callable $handler): void {}
    public static function minify(bool $state = true): void {}
    public static function metaPreset(string $type, array $data = []): void {}
    public static function breadcrumb(array $crumbs): void {}
    public static function reset() {}
    /** Return true only the first time a given key is seen in this request. */
    public static function once(string $key): bool {}
    /** Merge a conditional class map into a class string (Blade-style @class). */
    public static function classes(array $map): string {}
    public static function head(array $data) {}
    public static function buildHead() {}
    public static function newHTML($tag = NULL, $attributes = [], $content = '') {}
    public static function singleHTML($html = []) {}
    public static function mergeHTML(array $htmlParts) {}
    public static function p2j($php, $json = true) {}
    public static function h2p($html, $json = true, $echo = false, $pre = false) {}
    public static function css($rules) {}
    public static function countElements($input) {}
    public static function generateId($fullTag, $attributeString, $content) {}
    public static function import($type, $source, $location = 'head', $version = NULL) {}
    public static function header($content) {}
    public static function body($content, $bodyPram = []) {}
    public static function streamJS($thisPath = '', $stream = '', $rootPath = '') {}
    public static function newJS($js) {}
    public static function phjs($js): void {}
    public static function use(array|string $libs): void {}
    public static function render_h(): string {}
    public static function render_c(): string {}
    public static function render_b(): string {}
    public static function render_j($state = true) {}
    public static function app(string $stream, callable $producer) {}
    public static function render(): string {}
    public function __call(string $name, array $arguments) {}
    public static function __callStatic(string $name, array $arguments) {}
    public static function set(string $varName, string $value, string $type = 'var'): string {}
    public static function op(string $f1, string $op, string $f2): string {}
    public static function get(string ...$varNames): string {}
    public static function endFun(): string {}
    public static function endCod(): string {}
}

/** Source: library/PHJS.php */
class PHJS {
    /** Smart Asset Manager */
    public static function assets(array $options = []): string {}
    /** Fluent Entry Point */
    public static function js(): \PHJS_Chain {}
    /** Magic Static Caller for full JS support */
    public static function __callStatic($name, $args) {}
    /** Smart HTML Renderer */
    public static function render(string $html): string {}
    public static function parse(string $dsl): string {}
    public static function alpineData(string $name, array $obj): string {}
    public static function alpineStore(string $name, array $obj): string {}
    public static function alpineBind(string $name, array $obj): string {}
    public static function el(): string {}
    public static function refs(string $name = ''): string {}
    public static function store(string $name): string {}
    public static function watch(string $prop, string $callback): string {}
    public static function dispatch(string $event, array $detail = []): string {}
    public static function nextTick(string $callback): string {}
    public static function root(): string {}
    public static function data(): string {}
    public static function id(string $name): string {}
    public static function state_magic(): string {}
    public static function params_magic(): string {}
    public static function route_magic(): string {}
    public static function ui_magic(): string {}
    public static function os_magic(): string {}
    public static function t_magic(): string {}
    public static function router_magic(): string {}
    public static function clipboard_magic(): string {}
    public static function hxProcess(string $sel): string {}
    public static function hxTrigger(string $sel, string $event): string {}
    public static function hxAjax(string $method, string $url, string $target): string {}
    public static function hxRemove(string $sel): string {}
    public static function hxAddClass(string $sel, string $cls): string {}
    public static function hxRemoveClass(string $sel, string $cls): string {}
    public static function hxToggleClass(string $sel, string $cls): string {}
    public static function hxConfig(array $config): string {}
    public static function const($name, $value = NULL): string {}
    public static function let($name, $value = NULL): string {}
    public static function var($name, $value = NULL): string {}
    public static function log($msg): string {}
    public static function error($msg): string {}
    public static function warn($msg): string {}
    public static function table($msg): string {}
    public static function localSet(string $key, $val): string {}
    public static function localGet(string $key): string {}
    public static function localRemove(string $key): string {}
    public static function sessionSet(string $key, $val): string {}
    public static function sessionGet(string $key): string {}
    public static function cookieSet(string $name, string $value, int $days = 7): string {}
    public static function html(string $sel, string $html): string {}
    public static function text(string $sel, string $text): string {}
    public static function val(string $sel, $val): string {}
    public static function addClass(string $sel, string $cls): string {}
    public static function removeClass(string $sel, string $cls): string {}
    public static function toggleClass(string $sel, string $cls): string {}
    public static function css(string $sel, string $prop, string $val): string {}
    public static function attr(string $sel, string $attr, string $val): string {}
    public static function remove(string $sel): string {}
    public static function event(string $sel, string $evt, string $code): string {}
    public static function onReady(string $code): string {}
    public static function redirect(string $url): string {}
    public static function reload(): string {}
    public static function alert($msg): string {}
    public static function fetch(string $url, array $opts = []): string {}
    public static function raw(string $code): string {}
    public static function confirm(string $message): string {}
    public static function prompt(string $message, string $default = ''): string {}
    public static function open(string $url, string $target = '_blank', string $features = ''): string {}
    public static function back(): string {}
    public static function print(): string {}
    public static function focus(string $selector): string {}
    public static function blur(string $selector): string {}
    public static function scrollTo(string $selector, string $behavior = 'smooth'): string {}
    public static function copy(mixed $text): string {}
    public static function stopPropagation(string $eventVar = 'e'): string {}
    public static function matchMedia(string $query): string {}
    public static function raf(mixed $callback): string {}
    public static function geolocation(mixed $onSuccess, array $options = []): string {}
    public static function debounce(mixed $callback, int $wait = 250): string {}
    public static function throttle(mixed $callback, int $wait = 250): string {}
    public static function appReady(string $code): string {}
    public static function appNavigate(string $url): string {}
    public static function appLink(string $url): string {}
    public static function appApi(string $url): string {}
    public static function appRoutePath(string $url = ''): string {}
    public static function appToast(string $msg, string $type = 'info'): string {}
    public static function appModal(string $id, string $action = 'open'): string {}
    public static function appProgress(bool $start = true): string {}
    public static function appTheme(string $name): string {}
    public static function appThemeToggle(): string {}
    public static function appValidate(string $selector): string {}
    public static function appCheck(string $selector, ?string $successMsg = NULL): string {}
    public static function appSeo(array $config): string {}
    public static function appI18n(string $lang): string {}
    public static function appStoreGet(string $name): string {}
    public static function appStoreSet(string $name, $value): string {}
    public static function appStoreDispatch(string $action, $payload = NULL): string {}
    public static function appDbStorageSet(string $key, $val): string {}
    public static function appDbStorageGet(string $key): string {}
    public static function appDbStorageDel(string $key): string {}
    public static function appDbSync(string $namespace, string $url): string {}
    public static function appRequest(string $url, array $opts = []): string {}
    public static function appUpload(string $fileVar, string $endpoint, array $options = []): string {}
    public static function appSearch(string $indexName, string $query): string {}
    public static function appSearchIndex(string $indexName, array $data): string {}
    public static function appHardware(string $type, string $action = 'connect', array $args = []): string {}
    public static function appDrmProtect(string $selector, array $config = []): string {}
    public static function appFsRead(string $accept = '.txt,.json,.md'): string {}
    public static function appFsSave(string $content, string $defaultName = 'export.txt'): string {}
    public static function appMediaInit(string $selector, array $options = []): string {}
    public static function appChartInit(string $selector, array $options = []): string {}
    public static function appWorker(string $task, array $data = []): string {}
    public static function appInspector(): string {}
    public static function appPalette(): string {}
    public static function appA11yTrap(string $selector): string {}
    public static function appDesignSet(string $name, string $value): string {}
    public static function appDesignGet(string $name): string {}
    public static function appTimeFormat(string $dateVar = 'new Date()', string $pattern = 'YYYY-MM-DD HH:mm:ss'): string {}
    public static function appTimeAgo(string $dateVar): string {}
    /** Local enrollment-preview helper only; server-side PHTP must verify codes. */
    public static function appAuthTotp(string $secret, array $options = []): string {}
    public static function appOAuthStart(string $url, array $options = []): string {}
    public static function appOAuthCallback(array $result = [], array $options = []): string {}
    public static function appTwoFactorSubmit(string $endpoint, string $codeExpression, array $options = []): string {}
    public static function appPaymentStart(string $endpoint, array $data = [], array $options = []): string {}
    public static function appPaymentStatus(string $endpoint, array $options = []): string {}
    public static function appHeroUpdate(string $selector): string {}
    public static function appAnimateTo(string $selector, array $props, array $options = []): string {}
    public static function appAnimateSpring(string $selector, array $props): string {}
    public static function appFontLoad(string $name, string $url): string {}
    public static function appAi(string $prompt, array $opts = []): string {}
    public static function appXrInit(array $opts = []): string {}
    public static function appPwaEnable(array $opts = []): string {}
    public static function appHydrate(): string {}
    public static function appStream(string $url, array $opts = []): string {}
    public static function appStreamPost(string $url, mixed $payload = NULL, array $opts = []): string {}
    public static function appStreamAbort(string $id): string {}
    public static function appJobPoll(string $url, array $opts = []): string {}
    public static function appJobStop(string $id): string {}
    public static function appCopy(string $textOrSelector, array $opts = []): string {}
    public static function appShare(array $data = []): string {}
    public static function appCountdown(string $selector, array $opts = []): string {}
    public static function appMask(string $selector, string $pattern): string {}
    public static function appDirtyGuard(string $selector = 'form', array $opts = []): string {}
    public static function appSpeechListen(array $opts = []): string {}
    public static function appSpeechSpeak(string $textOrSelector, array $opts = []): string {}
    public static function appImageCompress(\PHJSExpression|string $fileVar = 'file', array $opts = []): string {}
    public static function appInfinite(string $sentinelSelector, array $opts = []): string {}
    /** Mark trusted input as executable JavaScript instead of a JS string. */
    public static function expr(string $code): \PHJSExpression {}
    /** Translate a PHP value into a JavaScript value. */
    public static function value(mixed $value): string {}
    public static function translate(mixed $value): string {}
    public static function arrayValue(array $values): \PHJSExpression {}
    public static function object(object|array $values): \PHJSExpression {}
    /** Build a JavaScript template literal. */
    public static function template(string $template, array $values = []): \PHJSExpression {}
    public static function statement(\PHJSExpression|string $code): string {}
    public static function program(mixed ...$parts): string {}
    public static function compile(mixed $definition): string {}
    public static function module(array $definitions): string {}
    /** Declarative JavaScript compiler. */
    public static function build(mixed $definition): string {}
    public static function arrow(array|string $params, mixed $body, bool $async = false, bool $expression = false): \PHJSExpression {}
    public static function functionDef(string $name, array $params, mixed $body, bool $async = false, bool $generator = false): string {}
    public static function assign(string $target, mixed $value, string $operator = '='): string {}
    public static function returnValue(mixed $value = NULL): string {}
    public static function throwValue(mixed $value): string {}
    public static function awaitValue(mixed $value): \PHJSExpression {}
    public static function invoke(\PHJSExpression|string $callable, mixed ...$args): \PHJSExpression {}
    public static function construct(string $className, mixed ...$args): \PHJSExpression {}
    public static function dynamicImport(string $from): \PHJSExpression {}
    public static function ternary(mixed $test, mixed $truthy, mixed $falsy): \PHJSExpression {}
    public static function ifBlock(mixed $test, mixed $then, mixed $else = NULL): string {}
    public static function forOf(string $value, mixed $iterable, mixed $body, string $key = ''): string {}
    public static function whileBlock(mixed $test, mixed $body): string {}
    public static function doWhileBlock(mixed $body, mixed $test): string {}
    public static function forBlock(mixed $init, mixed $test, mixed $update, mixed $body): string {}
    public static function switchBlock(mixed $test, array $cases, mixed $default = NULL): string {}
    public static function tryCatch(mixed $try, string $catch, mixed $catchBody, mixed $finally = NULL): string {}
    public static function classDef(string $name, array $methods, ?string $extends = NULL): string {}
    public static function importModule(string $from, ?string $default = NULL, array $named = []): string {}
    public static function exportDefault(mixed $value): string {}
    public static function exportNamed(array $names): string {}
    /** Explicit JS Function Caller */
    public static function call(string $name, ...$args): string {}
    /** Wrap JS in Script Tag */
    public static function script(string $js, bool $module = false): string {}
    public static function moduleScript(array|string $definition): string {}
    public static function gen(string $humanLanguage): string {}
}

/** Source: library/PHJS.php */
class PHJSExpression {
    public function __construct(string $code) {}
    public function code(): string {}
    public function __toString(): string {}
}

/** Source: library/PHJS.php */
class PHJS_Chain {
    public function __call($name, $args) {}
    public function render(): string {}
    public function __toString(): string {}
}

/** Source: library/PHJT.php */
class PHJT {
    /** Updates the encryption key. */
    public static function key(string $new_key): array {}
    /** Rotate the secret key. */
    public static function rotate(string $newSecretKey): array {}
    /** Set a new default algorithm for signing */
    public static function algorithm(string $newAlgorithm): array {}
    /** Create a JWT token with claims */
    public static function create(array $payload, int $expiresIn = 3600, ?string $algorithm = NULL): array {}
    /** Verify and decode the JWT token */
    public static function verify(string $jwt, ?string $algorithm = NULL): array {}
}

/** Source: library/PHLS.php */
class PHLS {
    /** Switch PHLS back to default single-host SQLite storage. */
    public static function useSqlite(): void {}
    /** Use a shared SQL database via PHDB for multi-server cluster state, locks & rate limits. */
    public static function useDatabase(string $table = '_phls_store', string $tagTable = '_phls_tags'): void {}
    /** Use Redis (zero-extension RESP2 TCP client) for multi-server shared cluster state. */
    public static function useRedis(string $host = '127.0.0.1', int $port = 6379, string $password = '', string $prefix = 'mystack:phls:', int $db = 0, float $timeout = 1.5): void {}
    /** Return active storage driver ('sqlite' | 'database' | 'redis'). */
    public static function clusterDriver(): string {}
    /** Closes the database connection. Intended for use with register_shutdown_function. */
    public static function disconnect() {}
    /** Sets the storage file path. Must be called before any other method. */
    public static function setFile(string $path) {}
    /** Checks storage availability and optionally verifies an actual write/read/delete cycle. */
    public static function checker(bool $write_test = false): array {}
    /** Adds or updates a key-value pair, wrapping the operation in a transaction. */
    public static function add(string $key, $value, ?int $expiration = NULL, array $tags = []): bool {}
    /** Stores a value only when the key does not already exist. */
    public static function addIfAbsent(string $key, $value, ?int $expiration = NULL, array $tags = []): bool {}
    /** Alias for add(). Included for API completeness. */
    public static function update(string $key, $value, ?int $expiration = NULL, array $tags = []): bool {}
    /** Alias for add(). Stores or updates a key-value pair with optional TTL (minutes) and tags. */
    public static function set(string $key, $value, ?int $expiration = NULL, array $tags = []): bool {}
    /** Removes a key-value pair. Handles nested keys automatically. */
    public static function remove(string $key) {}
    /** Manually expires a specific key. */
    public static function expire(string $key) {}
    /** Manually expires all keys. */
    public static function expireAllExpired() {}
    /** Checks if a key exists and has expired. */
    public static function isExpired(string $key): bool {}
    /** Gets details (value and expiration) of all expired keys. */
    public static function getExpiredDetails(): array {}
    /** Gets details (value and expiration) of all active (non-expired) keys. */
    public static function getActiveDetails(): array {}
    /** Adds a value to an array, keeping the array size at a specified limit. */
    public static function limitizer(string $key, $value, int $limit = 20, ?int $expiration = NULL) {}
    /** Retrieves a value by its key. Handles nested keys automatically. */
    public static function get(string $key) {}
    /** Retrieves all active (non-expired) key-value pairs. */
    public static function getAll(): array {}
    /** *** NEW: "Cache & Fetch" atomic operation. *** */
    public static function remember(string $key, int $expiration, callable $callback, array $tags = []) {}
    /** Atomically increments a numeric value. */
    public static function increment(string $key, int $amount = 1, ?int $expiration = NULL): int {}
    /** Atomically decrements a numeric value. */
    public static function decrement(string $key, int $amount = 1, ?int $expiration = NULL): int {}
    /** Flushes (removes) all cache entries associated with a given tag. */
    public static function flushByTag(string $tag) {}
    /** Alias for flushByTag(). Removes all cache entries associated with a given tag. */
    public static function flushTag(string $tag) {}
    /** Removes all entries from the database. Use with caution! */
    public static function removeAll(bool $shrink = true) {}
}

/** Source: library/PHLS.php */
class PHLS_DatabaseBackend {
    public function __construct(string $table = '_phls_store', string $tagTable = '_phls_tags') {}
    public function checker(bool $writeTest = false): array {}
    public function add(string $key, mixed $value, ?int $expiration = NULL, array $tags = []): bool {}
    public function addIfAbsent(string $key, mixed $value, ?int $expiration = NULL, array $tags = []): bool {}
    public function get(string $key): mixed {}
    public function remove(string $key): bool {}
    public function increment(string $key, int $amount = 1, ?int $expiration = NULL): int {}
    public function limitizer(string $key, mixed $value, int $limit = 20, ?int $expiration = NULL): bool {}
    public function isExpired(string $key): bool {}
    public function cleanup(): void {}
    public function getExpiredDetails(): array {}
    public function getActiveDetails(): array {}
    public function getAll(): array {}
    public function flushByTag(string $tag): bool {}
    public function removeAll(): void {}
}

/** Source: library/PHLS.php */
class PHLS_RedisBackend {
    public function __construct(string $host, int $port, string $password, string $prefix, int $db, float $timeout) {}
    public function checker(bool $writeTest = false): array {}
    public function add(string $key, mixed $value, ?int $expiration = NULL, array $tags = []): bool {}
    public function addIfAbsent(string $key, mixed $value, ?int $expiration = NULL, array $tags = []): bool {}
    public function get(string $key): mixed {}
    public function remove(string $key): bool {}
    public function increment(string $key, int $amount = 1, ?int $expiration = NULL): int {}
    public function limitizer(string $key, mixed $value, int $limit = 20, ?int $expiration = NULL): bool {}
    public function isExpired(string $key): bool {}
    public function cleanup(): void {}
    public function getExpiredDetails(): array {}
    public function getActiveDetails(): array {}
    public function getAll(): array {}
    public function flushByTag(string $tag): bool {}
    public function removeAll(): void {}
}

/** Source: library/PHML.php */
class PHML {
    /** Share data globally across all PHML renders. */
    public static function share(array $data) {}
    /** Render DSL from a file. */
    public static function partial(string $filePath, array $localData = []): string {}
    /** Set the layout for the current page. */
    public static function layout(string $dsl, array $data = []) {}
    /** Define a block of content for a layout. */
    public static function block(string $name, string $content) {}
    /** Output a block in a layout. */
    public static function yieldBlock(string $name, string $default = ''): string {}
    /** Register a new UI component with optional assets. */
    public static function component(string $name, $template, array $assets = []) {}
    /** Check if a component exists. */
    public static function hasComponent(string $name): bool {}
    /** Get the flattened attribute alias map. */
    public static function getFlatAttrMap() {}
    /** Main render function for PHML DSL. */
    public static function render(string $dsl, array $localData = []): string {}
    /** Magic call for static tag functions and components. */
    public static function __callStatic($name, $arguments) {}
    /** PHML Constructor. */
    public function __construct(string $tag, array $attrs, array $children) {}
    /** Convert PHML object to HTML string. */
    public function __toString(): string {}
    /** Initialize PHML output buffering. */
    public static function init() {}
    /** Enable or disable the automatic application-script tag. */
    public static function autoAssets(bool $enabled = true): void {}
    /** Alias for init(). */
    public static function use() {}
    /** Set global meta configuration. */
    public static function meta(array $config) {}
    /** Set the page title. */
    public static function title($text) {}
    /** Add JavaScript code to the stack. */
    public static function js(...$codes) {}
    /** Add CSS code to the stack. */
    public static function css(...$codes) {}
    /** Set UI configuration for PHCS. */
    public static function uiConfig(array $config) {}
    /** Add content to the head section stack. */
    public static function head(...$codes) {}
    /** Add content to the footer section stack. */
    public static function footer(...$codes) {}
    /** Set attributes for the <html> tag. */
    public static function html(array $attributes) {}
    /** Set attributes for the <body> tag. */
    public static function body(array $attributes) {}
    /** Clear the generated cache files. */
    public static function clearCache() {}
    /** Post-process HTML content for output buffering. */
    public static function process($htmlContent) {}
}

/** Source: library/PHMO.php */
class PHMO {
    public static function configure(array $options = []): array {}
    public static function config(): array {}
    public static function requestId(): string {}
    public static function traceId(): string {}
    public static function isProbeRequest(): bool {}
    public static function registerRoutes(): void {}
    /** Builds a bounded log report suitable for dashboards and local tooling. */
    public static function report(?string $date = NULL, int $limit = 500, string $level = '', string $search = ''): array {}
    public static function health(bool $withDependencies = false): array {}
    /** Returns today's request metrics by reading PHMO's own structured logs. */
    public static function metrics(?string $date = NULL): array {}
    public static function log(string $level, string $event, array $context = []): bool {}
    public static function finishRequest(): void {}
    /** Unified Sci-Fi DevTools Hub (Overview, Monitor, API Bar, CDN, LiveMap). */
    public static function devtools(string $route = '/devtool', array|string|null $password = NULL, ?bool $enabled = NULL, array $options = []): void {}
}

/** Source: library/PHOB.php */
class PHOB {
    public static function capability(): array {}
    /** Build protected output from one or more PHP files using the phob extension. */
    public static function build(array|string $input, array|string $output, array $skip = [], array $skipName = [], array $customName = [], array $config = []) {}
    /** Execute a PHOB-protected file after verifying security constraints */
    public static function use(string $file, string $lisense) {}
    /** Get the unique device ID for the current machine */
    public static function deviceID() {}
}

/** Source: library/PHOP.php */
class PHOP {
    /** 🌟 THE MAIN IMAGE OPTIMIZER ENGINE (With Target Size AI) 🌟 */
    public static function img($source, $output = 'preview', $options = []) {}
    /** 🎬 FULL POTENTIAL VIDEO ENGINE (Video to High-Quality GIF / Single Image) */
    public static function video($source, $output = 'preview', $options = []) {}
    /** 🗜️ ZIP Compressor */
    public static function zip($source, $output_path) {}
    /** 📝 Text & Data Optimizer */
    public static function text($data, $action = 'compress') {}
}

/** Source: library/PHPA.php */
class PHPA {
    public static function fake(bool $enabled = true): void {}
    public static function isFake(): bool {}
    public static function recordSandboxEntry(string $kind, string $id, array $record): void {}
    public static function findSandboxEntry(string $kind, string $id): ?array {}
    public static function sandboxHistory(int $limit = 30): array {}
    public static function clearSandboxHistory(): bool {}
    public static function gateway(string $name): \PHPAGatewayInterface {}
    public static function charge(float $amount, string $currency, \PHPAGatewayInterface|string $gateway, string $orderId = '', array $options = []): array {}
    public static function verify(\PHPAGatewayInterface|string $gateway, string $transactionId, array $options = []): array {}
    public static function refund(\PHPAGatewayInterface|string $gateway, string $transactionId, ?float $amount = NULL, array $options = []): array {}
    public static function handleWebhook(\PHPAGatewayInterface|string $gateway, string $payload, array $headers = [], array $context = []): array {}
    public static function gatewayProfiles(): array {}
    public static function studioHandler(array $input = []): array {}
    public static function studioMarkup(string $dataUrl = ''): string {}
    public static function studioCss(): string {}
    public static function studioScript(string $dataUrl = ''): string {}
    public static function courier(string $name): \PHPACourierInterface {}
    public static function extendCourier(string $name, callable $factory): void {}
    public static function courierAvailable(?string $region = NULL): array {}
    public static function courierProfile(string $name): array {}
    public static function extend(string $name, string $className): void {}
    public static function available(): array {}
    public static function gatewayCapabilities(string $name): array {}
    public static function __callStatic($name, $arguments): \PHPAGatewayInterface {}
}

/** Source: library/PHPA.php */
class PHPACourierInterface {
    public function setKeys(string $key1, string $key2 = '', string $key3 = '', string $key4 = ''): self {}
    public function configure(array $options): self {}
    public function sandbox(bool $status = true): self {}
    public function setTransport(?callable $callback): self {}
    public function create(array $shipment): array {}
    public function track(string $trackingId, array $options = []): array {}
    public function rate(array $shipment): array {}
    public function cancel(string $trackingId, array $options = []): array {}
    public function label(string $trackingId, array $options = []): array {}
    public function pickup(array $pickup): array {}
    public function call(string $operation, array $payload = [], array $options = []): array {}
    public function capabilities(): array {}
}

/** Source: library/PHPA.php */
class PHPAGatewayInterface {
    public function setKeys(string $key1, string $key2 = '', string $key3 = '', string $key4 = ''): self {}
    public function setLogic(?callable $chargeCallback = NULL, ?callable $verifyCallback = NULL): self {}
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
}

/** Source: library/PHPA.php */
class PHPA_Aamarpay {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Adyen {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Authorize {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_BaseGateway {
    public function setLogic(?callable $chargeCallback = NULL, ?callable $verifyCallback = NULL): self {}
    public function setRefundLogic(?callable $callback): self {}
    public function setWebhookLogic(?callable $callback): self {}
    /** Injectable transport for deterministic tests and private gateway adapters. */
    public function setTransport(?callable $callback): self {}
    public function timeout(int $seconds, ?int $connectSeconds = NULL): self {}
    public function expect(string $orderId, ?float $amount = NULL, ?string $currency = NULL): self {}
    public function setKeys(string $key1, string $key2 = '', string $key3 = '', string $key4 = ''): self {}
    public function sandbox(bool $status = true): self {}
    /** Enables built-in local simulator mode for key-free offline/sandbox testing. */
    public function fake(array|bool $config = true): self {}
    public function isFake(): bool {}
    public function capabilities(): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Binance {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Bitpay {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Bkash {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $paymentId): array {}
    public function execute(string $paymentId): array {}
    public function refundPayment(string $paymentId, string $trxId, float $amount, string $sku = 'refund', string $reason = 'Customer refund'): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Braintree {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Btcpay {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Coinbase {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Coingate {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Coinpayments {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Courier {
    public function __construct(array $profile) {}
    public function fake(array|bool $config = true): self {}
    public function isFake(): bool {}
    public function setKeys(string $key1, string $key2 = '', string $key3 = '', string $key4 = ''): self {}
    public function configure(array $options): self {}
    public function sandbox(bool $status = true): self {}
    public function setTransport(?callable $callback): self {}
    public function profile(): array {}
    public function name(): string {}
    public function capabilities(): array {}
    public function create(array $shipment): array {}
    public function track(string $trackingId, array $options = []): array {}
    public function rate(array $shipment): array {}
    public function cancel(string $trackingId, array $options = []): array {}
    public function label(string $trackingId, array $options = []): array {}
    public function pickup(array $pickup): array {}
    public function call(string $operation, array $payload = [], array $options = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Cryptocom {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Eps {
    public function setIds(string $merchantId, string $storeId): self {}
    public function setBaseUrl(string $baseUrl): self {}
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Flutterwave {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Lemonsqueezy {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Metamask {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Mollie {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Nagad {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $paymentRefId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Nexuspay {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Nowpayments {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Paddle {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Payoneer {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Paypal {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function capture(string $orderId): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Paystack {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Portwallet {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Razorpay {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function verifySignature(string $orderId, string $paymentId, string $signature): bool {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Rocket {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Shurjomukhi {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Square {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Sslcommerz {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
}

/** Source: library/PHPA.php */
class PHPA_Stripe {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
    public function webhook(string $payload, array $headers = [], array $context = []): array {}
    public function capabilities(): array {}
}

/** Source: library/PHPA.php */
class PHPA_Studio {
    public static function handle(array $input): array {}
    public static function css(): string {}
    public static function markup(string $dataUrl = ''): string {}
    public static function script(string $dataUrl = ''): string {}
}

/** Source: library/PHPA.php */
class PHPA_Surjopay {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Trustwallet {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Twocheckout {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPA.php */
class PHPA_Upay {
    public function charge(float $amount, string $currency, string $orderId, array $options = []): array {}
    public function verify(string $transactionId): array {}
    public function refund(string $transactionId, ?float $amount = NULL): array {}
}

/** Source: library/PHPB.php */
class PHPB {
    /** Configure PHPB runtime behavior. */
    public static function configure(array $options = []): void {}
    /** Return merged PHPB runtime configuration. */
    public static function config(): array {}
    /** Determine whether PHPB runtime and builder routes are enabled. */
    public static function isEnabled(): bool {}
    /** Auto-mount active builder routes onto PHRO without duplicating user routes. */
    public static function registerRoutes(): int {}
    /** Dispatch DevTools Builder API actions safely after auth & CSRF checks. */
    public static function handleApi(string $action, array $input = []): array {}
    /** Render isolated HTML output for the Builder Live Review iframe. */
    public static function renderPreview(array $payload = []): string {}
    /** List all flat component/*.php and app/*.php files, connections, routes, and blueprints. */
    public static function listAll(): array {}
    /** Load a single flat component/*.php or app/*.php artifact with canvas & metadata. */
    public static function load(string $name, string $scope = 'component'): array {}
    /** Save or create a component/*.php or app/*.php artifact atomically with revision history. */
    public static function save(array $payload): array {}
    /** Delete a component/*.php or app/*.php artifact after dependency validation. */
    public static function delete(string $name, string $scope = 'component', bool $force = false): array {}
    /** Return saved revision timestamps for an artifact. */
    public static function history(string $name, string $scope = 'component'): array {}
    /** Restore a previous snapshot from revision history. */
    public static function restore(string $name, string $versionId, string $scope = 'component'): array {}
    /** Lint PHP + PHJC directives + HTML tags using PHP's non-executing TOKEN_PARSE tokenizer. */
    public static function lintSource(string $code, string $scope = 'component'): array {}
    /** Format HTML/CSS/JS/PHJC/PHP cleanly with predictable indentation. */
    public static function formatSource(string $code, string $lang = 'php'): string {}
    /** Compile visual GrapesJS HTML + CSS + JS into clean idiomatic MyStack source code. */
    public static function compileToMyStack(array $design): string {}
    /** Extract HTML, CSS, and JS segments from a PHP/PHJC template for the visual editor. */
    public static function extractVisualFromCode(string $code): array {}
    /** Parse connections, slots, variables, layout parent, and class methods from source code. */
    public static function extractMeta(string $code): array {}
    /** Auto-generate a clean flat app/*Controller.php + optional route + view binding. */
    public static function scaffoldController(array $spec): array {}
    /** Persist layout, component, and backend connections cleanly. */
    public static function saveConnection(array $payload): array {}
    /** Create or update a dynamic PHRO route managed by PHPB. */
    public static function saveRoute(array $payload): array {}
    /** Delete a PHPB-managed route by ID. */
    public static function deleteRoute(string $id): array {}
    /** Search live PHUI catalog entries and return studio-ready HTML snippets. */
    public static function phuiCatalog(string $query = '', string $group = '', int $limit = 120): array {}
    /** Scan src/{img,video,audio,doc,files,upload} media assets for Studio Media Manager. */
    public static function mediaLibrary(string $folder = ''): array {}
    /** Upload a validated media asset into src/{img|video|audio|doc|files|upload}. */
    public static function uploadMedia(string $folder, array $file): array {}
    /** AI for Code Builder & UI Generator (Auto PHAI cluster + Smart Local MyStack Synthesizer). */
    public static function aiGenerateUi(array $payload): array {}
    /** Safely remove a file from src/{img|video|audio|doc|files|upload}. */
    public static function deleteMedia(string $folder, string $relPath): array {}
    /** Apply one of the built-in MyStack starter blueprints to flat component/ & app/ files. */
    public static function applyBlueprint(string $blueprintId, string $targetName = '', bool $overwrite = false, array|bool $options = false): array {}
    /** Render Builder Pro Studio HTML pane markup for PHMO::devtools(). */
    public static function studioMarkup(string $dataUrl): string {}
    /** Return scoped stylesheet for the Builder DevTools workspace pane. */
    public static function studioCss(): string {}
    /** Return Studio JS script tag + Ace/GrapesJS/Tailwind offline-first loaders + MyStack IDE integration. */
    public static function studioScript(string $dataUrl): string {}
    /** Return all available A-Z starter blueprints & architecture modes. */
    public static function starterCatalog(): array {}
    /** Resolve a starter slug or alias to its canonical blueprint ID. */
    public static function resolveStarterSlug(string $slug): string {}
    public static function flowCatalog(): array {}
    /** Build 1,080+ searchable Frontend & Backend Flow Presets for DevTools Visual Flow. */
    public static function flowPresetsCatalog(): array {}
    /** Compile a Frontend Visual Flow graph into scoped, SPA-safe, selector-aware JavaScript/PHJS. */
    public static function compileFlowToFrontendJs(array $graph): string {}
    /** Compile a Backend Visual Flow graph into clean static MyStack controller PHP code. */
    public static function compileFlowToBackendPhp(array $graph, array $context = []): array {}
    /** Compile & save a Visual Flow graph cleanly into component/*.php (JS) or app/*.php (PHP method). */
    public static function applyFlow(array $payload): array {}
    /** Boot saved runtime DB, SMTP, and Theme Token styles cleanly onto active MyStack libraries. */
    public static function bootProjectRuntime(bool $forceDb = false): void {}
    /** Return default Global Design Tokens compatible with PHUI & Tailwind utility themes. */
    public static function defaultThemeTokens(): array {}
    /** Return merged Global Design Tokens persisted in .mystack/phpb.json. */
    public static function getThemeTokens(): array {}
    /** Save Global Design Tokens atomically. */
    public static function saveThemeTokens(array $input): array {}
    /** Compile Design Tokens into scoped CSS variables & PHUI semantic theme utility classes. */
    public static function themeTokensCss(): string {}
    /** Return safe non-secret project settings for DevTools Config UI. */
    public static function getPublicSettings(): array {}
    /** Save project site metadata and optional SMTP mail settings (Priority 1: index.php, fallback: PHLS temporary). */
    public static function saveProjectSettings(array $input): array {}
    /** Send an SMTP verification email using active PHEM or temporary PHLS credentials. */
    public static function testMailSend(array $input): array {}
    /** Inspect PHUI component props schema and return live re-rendered HTML with custom props. */
    public static function phuiPropsInspect(string $slug, mixed $props): array {}
    /** Inspect active PHDB driver health, tables, columns, and row counts. */
    public static function dbStatus(): array {}
    /** Save DB connection configuration (Priority 1: index.php, fallback: PHLS temporary) and test live connection. */
    public static function dbSaveConfig(array $input): array {}
    /** Create or safely alter a database table visually using PHDB::createTable / syncSafe. */
    public static function dbSaveTable(array $input): array {}
    public static function dbDropTable(array $input): array {}
    public static function dbRows(array $input): array {}
    public static function dbSaveRow(array $input): array {}
    public static function dbDeleteRow(array $input): array {}
    /** 1-Click Smart Form-to-Database Generator: creates PHDB table + PHRO POST Controller + active route + PHJS flow. */
    public static function formToDb(array $input): array {}
    /** 1-Click Auto Admin CRUD Panel Generator from any database table. */
    public static function generateAdminCrud(array $input): array {}
    /** Guided Full-Stack Site Wizard: builds cohesive Layout, multi-page Views, DB tables, Controllers & Routes in 1 click. */
    public static function runSiteWizard(array $input): array {}
    /** Sandboxed Live Endpoint / Controller Tester for Builder routes & app controllers (no external SSRF). */
    public static function testEndpoint(array $input): array {}
    /** Production Go-Live Pre-Flight Security & Readiness Checklist. */
    public static function preflightAudit(): array {}
    public static function preflightApplyFix(array $input): array {}
}

/** Source: library/PHQR.php */
class PHQR {
    /** Generate a memory-safe PNG data URI. */
    public static function make($data, int $size = 8, int $margin = 4): string {}
}

/** Source: library/PHRO.php */
class PHRO {
    /** Initializes the router. This can be called manually to set a custom base path, */
    public static function initialize($custom_base_path = NULL) {}
    public static function recordCaptchaFailure(string $scope = 'default', int $ttlMinutes = 15): int {}
    public static function resetCaptchaFailures(string $scope = 'default'): void {}
    public static function getCaptchaFailures(string $scope = 'default'): int {}
    public static function isCaptchaRequired(string $scope = 'default', ?int $threshold = NULL): bool {}
    /** Issue a randomized 3-mode server-bound CAPTCHA challenge (svg_text, math_logic, or shape_pick). */
    public static function issueCaptcha(string $scope = 'default', ?int $forceType = NULL): array {}
    /** Verify a single-use CAPTCHA challenge & issue a scoped server-side pass token on success. */
    public static function verifyCaptcha(string $challengeId, string $answer, string $scope = 'default', bool $issuePass = true): array {}
    /** Validate and consume a single-use CAPTCHA pass token issued by verifyCaptcha(). */
    public static function consumeCaptchaPass(string $passToken, string $scope = 'default'): bool {}
    public static function enforceCaptcha(string $scope = 'default', ?array $input = NULL, ?int $threshold = NULL): bool {}
    /** Route middleware helper for zero-bypass CAPTCHA enforcement on protected routes. */
    public static function captchaMiddleware(string $scope = 'default', ?int $threshold = NULL): callable {}
    public static function guard(array $config = []) {}
    /** Public proxy-aware HTTPS check for framework components such as PHCO. */
    public static function secure(): bool {}
    /** Return the session CSRF token, creating it when necessary. */
    public static function getToken(): string {}
    /** Return a ready-to-render hidden CSRF field. */
    public static function csrfField(): string {}
    /** Rotate and return the current session CSRF token. */
    public static function regenerateToken(): string {}
    /** Trust forwarding headers only from these reverse-proxy IP addresses. */
    public static function trustProxies(array $ipAddresses): void {}
    /** Get the root URL for the application. */
    public static function root() {}
    /** Public accessor to get the variables from the current route's callback context. */
    public static function getCallbackContext(): array {}
    /** Define a route for GET method. */
    public static function get(string $url, $callback): self {}
    /** Define a route for POST method. */
    public static function post(string $url, $callback): self {}
    /** Define a route for PUT method. */
    public static function put(string $url, $callback): self {}
    /** Define a route for PATCH method. */
    public static function patch(string $url, $callback): self {}
    /** Define a route for DELETE method. */
    public static function delete(string $url, $callback): self {}
    /** Define a route for HEAD method. */
    public static function head(string $url, $callback): self {}
    /** Define a route for OPTIONS method. */
    public static function options(string $url, $callback): self {}
    /** Creates a route group with shared attributes that can be chained. */
    public static function group(string $prefix, callable $callback): self {}
    /** Registers a full set of CRUD routes. */
    public static function crud(string $uri, array|string $controller, array $options = []): self {}
    /** Registers a common set of routes for a resource using only GET and POST methods. */
    public static function gap(string $uri, array|string $controller, array $options = []): self {}
    /** Registers two essential routes for a single resource URI: a GET and a POST. */
    public static function sgap(string $uri, array|string $controller, array $options = []): self {}
    /** Define a route for custom HTTP method. */
    public static function add($method, $url, $callback) {}
    /** Assigns a name to the most recently defined route or group of routes. */
    public function name(string $name): self {}
    /** Attach middleware(s) to the most recently defined route. */
    public function middleware($middleware): self {}
    /** Enable or disable CSRF verification for the most recently defined route or group. */
    public function csrf(bool $enabled = true): self {}
    /** Exempt the most recently defined route or group from CSRF verification. */
    public function withoutCsrf(): self {}
    /** Attaches response headers to the most recently defined route or group. */
    public function header($header, ?string $value = NULL): self {}
    /** ⚡ THE ULTIMATE AI BRIDGE (MCP INTEGRATION) ⚡ */
    public function mcp(string $type, string $name, string $description, array $schema = []): self {}
    /** Gets the full filesystem path for a given resource using colon notation. */
    public static function gatherRequestData(): array {}
    /** Tracks failed attempts and enforces a block if the limit is exceeded. */
    public static function attempt($config_or_message = 'generic_attempt_fail', bool $return_details_override = false) {}
    /** Resets the failed attempt count for a specific event and client. */
    public static function resetAttempt(string $event_name): void {}
    /** ⚡ PHOP Ultimate Async & Parallel Engine (Simplified SSL Auto - Final) ⚡ */
    public static function task(...$tasks): void {}
    /** ⚡ PHOP Real-Time SSE Engine (Final - Heartbeat + Last-Event-ID Support) ⚡ */
    public static function stream(callable $messageProvider): void {}
    /** Open a Real-Time Channel (Receiver Route Setup). */
    public static function channel(string $channel_id): \PhroChannel {}
    /** Publish data/command to a specific channel (Sender Route Setup). */
    public static function publish(string $channel_id, string $command_name, $data = NULL): bool {}
    /** Get all defined routes or filter by short, link, and method. */
    public static function routes($path = NULL, $method = 'GET') {}
    /** Finds routes, generates URLs, or returns the current route details. */
    public static function route(?string $identifier = NULL, ?array $params = []) {}
    /** Get the source code of the callback for the specified route. */
    public static function source($short, $method = 'GET') {}
    /** Execute a configuration/callback when the current request host or IP matches. */
    public static function ifHost(array|string $hosts, callable $callback): bool {}
    public static function getUserIP() {}
    /** Gathers all HTTP request headers. */
    public static function gatherHeaders() {}
    /** Fetches Server/Caller Geolocation with multiple fallbacks. */
    public static function getGeolocationData() {}
    /** Extracts client identity data from the cookie if available. */
    public static function extractIdentityFromCookie() {}
    /** Create an unchangeable network identity key. */
    public static function netKey($data): string {}
    /** Create an unchangeable device identity key (The Fingerprint Master). */
    public static function deviceKey($data): string {}
    /** Decrypt the encrypted data */
    public static function decrypt($encryptedData) {}
    /** Updates the default encryption key. */
    public static function key($new_key, $dataPrint = false) {}
    /** Init the footprint/track. */
    public static function track($footprint = false) {}
    /** Collects and processes exhaustive request data, generates robust unique identifiers, */
    public static function footprint(): array {}
    /** Sets the identity cookie with encrypted user identity data. */
    public static function setIdentityCookie($params, $expiryTime = 525600): bool {}
    /** Extract comprehensive information from the HTTP_USER_AGENT string and store it in $params. */
    public static function userAgentInfo() {}
    /** Creates a clean, URL-safe, SEO-friendly slug from ANY language. */
    public static function createSlug(string $string, string $separator = '-'): string {}
    /** The Ultimate AI-Aware Sitemap Configuration Engine. */
    public function sitemap($options = true): self {}
    /** Marks a route to be "Disallowed" in robots.txt for specific user agents. */
    public function disallow($user_agents = '*'): self {}
    /** Marks a route to be "Allowed" in robots.txt. */
    public function allow($user_agents = '*'): self {}
    /** Generates a complete list of URLs for the sitemap. */
    public static function getSitemapRoutes(): array {}
    /** Configures and enables a universally compatible, auto-generated manifest.json. */
    public static function manifest(array $config): void {}
    /** Adds a custom URL entry to the sitemap. */
    public static function addSitemapEntry(string $loc, array $options = []): void {}
    /** Adds a custom line to the robots.txt file. */
    public static function addRobotsRule(string $rule): void {}
    /** Listen for incoming HTTP requests and execute matching route callback. */
    public static function listen($error_handler = NULL) {}
}

/** Source: library/PHRO.php */
class PhroAttemptShield {
    public function inspect(array $request_data, array $config) {}
    public function checkAndIncrementAttempt(string $event_name, int $max_attempts, int $block_duration_minutes, int $reset_after_minutes, string $block_message): array {}
    public function performAttemptReset(string $event_name): void {}
}

/** Source: library/PHRO.php */
class PhroChannel {
    public function __construct(string $channel_id) {}
    public function authorize(callable $callback): self {}
    public function worker(string $name, callable $handler, int $max_runs = 0, int $interval_seconds = 0): self {}
    public function listen(): void {}
}

/** Source: library/PHRO.php */
class PhroContentTypeShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroCsrfShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroFileUploadShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroGuard {
    public function __construct(array $config, array $request_data) {}
    /** Adds a custom shield to the guard. */
    public function addShield(string $key, \PhroShield $shield) {}
    /** Retrieves a shield instance by its key. */
    public function getShield(string $key): ?\PhroShield {}
    /** Removes a shield from the guard. */
    public function removeShield(string $key) {}
    /** Executes all enabled shields to protect the application. */
    public function protect() {}
    /** Blocks the request immediately and displays a forbidden message. */
    public static function block(string $message = 'Forbidden', int $code = 403) {}
}

/** Source: library/PHRO.php */
class PhroHeaderInspectionShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroHoneypotShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroOpenRedirectShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroRateLimitShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroSecurityException {
    public function __construct(string $message = '', int $code = 403, ?\Throwable $previous = NULL) {}
}

/** Source: library/PHRO.php */
class PhroShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroSqlInjectionShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRO.php */
class PhroXssShield {
    public function inspect(array $request_data, array $config) {}
}

/** Source: library/PHRQ.php */
class PHRQ {
    /** Send an HTTP request from PHP using cURL. */
    public static function php($method, $url, $headers = [], $body = NULL, $options = []) {}
    /** Generate JavaScript code for sending an HTTP request using XHR. */
    public static function js($method, $url, $headers = [], $body = NULL, $options = []) {}
    /** Set HTTP response headers for API responses. */
    public static function header($method = 'GET', $origin = '*', $contentType = 'application/json', $additionalHeaders = []) {}
    /** Enable or disable CORS for API responses. */
    public static function cross($enable = true, array|string $origin = '*', bool $credentials = false) {}
    /** Set HTTP response headers for API responses. */
    public static function status(int $code = 200, ?string $msg = NULL) {}
    /** Set HTTP response headers for file downloads. */
    public static function file($name, $length) {}
    public static function liveMapHostInfo(): array {}
    /** Handle live map data collection and processing based on the request. */
    public static function livemap(string $type = 'ui') {}
    /** Stream data to the client. */
    public static function stream(int $sleep = 1, string $type = 'text', ?callable $callback = NULL) {}
}

/** Source: library/PHSE.php */
class PHSE {
    /** Use default PHP file-backed sessions. */
    public static function useFiles(): void {}
    /** Use PHLS (SQLite, shared DB, or Redis cluster) as multi-node session storage. */
    public static function usePhls(string $prefix = 'phse:sess:', int $ttlSeconds = 0): void {}
    /** Store sessions directly in shared SQL database via PHDB for sticky-less load balancing. */
    public static function useDatabase(string $table = '_phse_sessions', int $ttlSeconds = 0): void {}
    /** Store sessions directly in Redis (zero PECL extensions needed) for cluster scaling. */
    public static function useRedis(string $host = '127.0.0.1', int $port = 6379, string $password = '', string $prefix = 'mystack:sess:', int $db = 0, float $timeout = 1.5, int $ttlSeconds = 0): void {}
    public static function driver(): string {}
    public static function clusterHandler(): ?\SessionHandlerInterface {}
    /** সেশন স্টার্ট করার সময় ডিফল্ট সিকিউরিটি কনফিগারেশন চেক করা। */
    public static function start() {}
    /** সেশন ভেরিয়েবল সেট করা। */
    public static function add($key, $value, $expiry = NULL) {}
    /** সেশন ভ্যালু আপডেট করা (শুধু যদি আগে থেকে সেট করা থাকে)। */
    public static function update($key, $value) {}
    /** সেশন ভ্যালু ডিলিট করা। */
    public static function remove($key) {}
    /** সেশন ভ্যালু পাওয়া। */
    public static function get($key, $default = NULL) {}
    /** সেশন ভেরিয়েবলটি অ্যাক্টিভ এবং ভ্যালিড কিনা তা চেক করা। */
    public static function isActive($key) {}
    /** সব সেশন ভেরিয়েবল ক্লিন করা। */
    public static function expireAll() {}
    /** সেশন ধ্বংস করা (Logout বা Reset এর জন্য)। */
    public static function removeAll() {}
    /** সিকিউরিটির জন্য সেশন আইডি রি-জেনারেট করা। */
    public static function regenerateId(bool $deleteOldSession = true) {}
    /** সমস্ত ভ্যালিড সেশন ডাটা রিটার্ন করা। */
    public static function getAll() {}
    /** ডিবাগিং মেথড: সেশন কখন এক্সপায়ার হবে তা দেখার জন্য। */
    public static function getExpiryTime($key) {}
}

/** Source: library/PHSE.php */
class PHSE_ClusterHandler {
    public function __construct(string $mode, string $target, int $ttlSeconds = 0, array $redisCfg = []) {}
    public function open(string $path, string $name): bool {}
    public function close(): bool {}
    public function read(string $id): string|false {}
    public function write(string $id, string $data): bool {}
    public function destroy(string $id): bool {}
    public function gc(int $max_lifetime): int|false {}
}

/** Source: library/PHTM.php */
class PHTM {
    /** Set the default timezone. */
    public static function setZone($timezone) {}
    /** Get the current default timezone. */
    public static function getZone() {}
    /** Get the current date and time in the specified format. */
    public static function getTime($format = 'Y-m-d H:i:s') {}
    /** Format a given timestamp according to the specified format. */
    public static function setTime($timestamp, $format = 'Y-m-d H:i:s') {}
    /** Calculate the difference between two date/times. */
    public static function calculate($datetime1, $datetime2 = NULL) {}
    /** Modify a date/time string by adding or subtracting a specified interval. */
    public static function modify($datetime, $modifier, $format = 'Y-m-d H:i:s') {}
    /** Change the format of a date/time string. */
    public static function format($datetime, $outputFormat) {}
    /** Convert a date/time string from 24-hour format to 12-hour format with a custom output format. */
    public static function to12h($datetime, $outputFormat = 'g:i:s A') {}
    /** Convert a date/time string from 12-hour format to 24-hour format with a custom output format. */
    public static function to24h($datetime, $outputFormat = 'H:i:s') {}
}

/** Source: library/PHTP.php */
class PHTP {
    /** Configure the account-level Authenticator service. */
    public static function configure(array $config = []): array {}
    /** Generate a Base32 secret. */
    public static function key($length = 24, $mode = 'TOTP') {}
    /** Generate an OTP/TOTP code. Offset is expressed in seconds. */
    public static function code($secret, $mode = 'TOTP', $digits = 6, $time = 30, $offset = 0, $algo = 'sha1') {}
    /** Verify an OTP/TOTP. The optional window checks adjacent TOTP periods. */
    public static function verify($otp, $secret, $mode = 'TOTP', $digits = 6, $time = 30, $offset = 0, $algo = 'sha1', $window = 0) {}
    /** Build a standards-compatible otpauth URI. */
    public static function url($account, $secret, $digits = NULL, $time = NULL, $issuer = NULL, $algo = NULL) {}
    /** Begin enrollment or rotation without replacing an active factor yet. */
    public static function enroll(string|int $account, array $options = []): array {}
    /** Confirm a pending enrollment and atomically activate it for the account. */
    public static function confirm(string|int $account, string|int $code): array {}
    /** Verify an Authenticator or one-time recovery code for an active account. */
    public static function authenticate(string|int $account, string|int $code): array {}
    /** Return non-sensitive enrollment status. */
    public static function status(string|int $account): array {}
    /** Replace recovery codes after proving possession of the current factor. */
    public static function recovery(string|int $account, string|int $currentCode): array {}
    /** Disable the factor. Force mode is intended only for an already-authorized administrator. */
    public static function disable(string|int $account, string|int|null $code = NULL, bool $force = false): array {}
}

/** Source: library/PHTR.php */
class PHTR {
    /** Translate a given input using a specified translation server. */
    public static function translate($input, $serverName = 'google', $source = 'auto', $target = 'English') {}
    /** Automatically detect and translate using all available servers. */
    public static function auto($input, $targetLanguage = 'en') {}
    /** Build the appropriate translation URL based on the server name. */
    public static function buildUrl($serverName, $text, $sourceLang, $targetLang) {}
    /** Parses the response from the translation server based on the server name. */
    public static function parseResponse($response, $serverName) {}
}

/** Source: library/PHUI.php */
class PHUI {
    public static function ui(string $slug, array $data = []): string {}
    public static function element(string $slug, array $data = []): string {}
    public static function section(string $slug, array $data = []): string {}
    public static function layout(string $slug, array $data = []): string {}
    public static function page(string $slug, array $data = []): string {}
    public static function exists(string $slug): bool {}
    public static function register(string $slug, callable|string $template, array $meta = [], bool $replace = false): bool {}
    public static function registerMany(array $components, bool $replace = false): int {}
    public static function alias(string $alias, string $target, bool $replace = false): bool {}
    public static function search(string $query = '', ?string $group = NULL, int $limit = 50): array {}
    public static function categories(): array {}
    public static function count(): int {}
    public static function attributes(array|string|null $attributes): string {}
    /** Inspect dynamic component content without changing the component template. */
    public static function check(string $value): array {}
    public static function render(string $slug, array $data = []): string {}
    public static function boot(): void {}
    public static function catalog(): array {}
}

/** Source: library/PHVD.php */
class PHVD {
    public static function check(array $rules, array|bool|null $data = NULL, bool $debug = false): array {}
}

/** Source: library/PHVD.php */
class PhvdInternalException {
}

/** Source: library/PHVD.php */
class PhvdRule {
    public static function unique(string $table, string $column, $except = NULL): string {}
    public static function exists(string $table, string $column): string {}
}

/** Source: library/PHWK.php */
class PHWK {
    /** Configure PHWK runtime settings cleanly (merges with defaults and persists toggleable metadata when needed). */
    public static function configure(array $options = []): array {}
    /** Resolve the default project-scoped Web Cron route (`/{PHCO::pre()}phwk/cron`). */
    public static function defaultWebCronRoute(): string {}
    /** Return effective runtime configuration (merged with persisted DevTools settings). */
    public static function config(): array {}
    /** Toggle automatic Execute-by-Request execution cleanly. */
    public static function enableOnRequest(bool $enabled = true): void {}
    /** Register PHWK shutdown hook for automatic Execute-by-Request on web traffic (skips CLI). */
    public static function boot(): void {}
    /** Return resolved `.mystack/console.sqlite` path. */
    public static function resolveDbPath(): string {}
    /** Open unified SQLite connection in WAL mode with backward-compatible column upgrades. */
    public static function db(): \PDO {}
    /** Close cached SQLite handle cleanly (useful during CLI cleanup/tests). */
    public static function disconnect(): void {}
    /** Register a named worker handler so jobs can be queued cleanly without serializing closures. */
    public static function register(string $name, callable $handler): void {}
    /** Register a lifecycle hook run before each job executes. */
    public static function before(callable $hook): void {}
    /** Register a lifecycle hook run after each job succeeds. */
    public static function after(callable $hook): void {}
    /** Register a lifecycle hook invoked when a job fails or moves to dead-letter. */
    public static function onFailed(callable $hook): void {}
    /** Queue a background job into `.mystack/console.sqlite` and return its numeric Job ID. */
    public static function push(array|string $job, array $payload = [], array $options = []): int {}
    /** Schedule a job after `$delaySeconds` delay. */
    public static function later(int $delaySeconds, array|string $job, array $payload = [], array $options = []): int {}
    /** Alias of `PHWK::push()` for intuitive async dispatch. */
    public static function async(array|string $job, array $payload = [], array $options = []): int {}
    /** Defer an in-memory closure/callback to execute right after the HTTP response finishes. */
    public static function defer(callable $callback, array $payload = []): void {}
    /** Queue sequential chained jobs so Step N+1 dispatches cleanly after Step N succeeds. */
    public static function chain(array $steps, array $options = []): array {}
    /** Queue a tracked batch of jobs with progress counters and optional `then` completion job. */
    public static function batch(array $jobs, array $options = []): array {}
    /** Queue an asynchronous AI request (supports offline `PHAI::local()` or `PHAI::cluster()`) without blocking HTTP users. */
    public static function ai(array|string $promptOrSpec, array $options = []): int {}
    /** Queue an SSRF-safe HTTPS webhook delivery with automatic retries. */
    public static function webhook(string $url, array $payload = [], array $options = []): int {}
    /** Queue an SMTP email via `PHEM::queue()` on the unified `.mystack/console.sqlite` queue. */
    public static function mail(string $from, string $name, mixed $to, mixed $cc, mixed $bcc, string $subject, string $message, int $delay = 0, int $tries = 3): array {}
    /** Register a fluent PHP cron schedule (`* * * * *`, 5-field cron, `@hourly`, `@daily`, `@every:60`). */
    public static function cron(string $name, string $expression, callable|array|string $handler, array $options = []): \PHWK_Schedule {}
    /** Register a fluent interval schedule running every `$seconds` seconds. */
    public static function every(string $name, int $seconds, callable|array|string $handler, array $options = []): \PHWK_Schedule {}
    /** Update in-memory schedule metadata cleanly from `PHWK_Schedule`. */
    public static function updateMemoryScheduleMeta(string $name, array $patch): void {}
    /** Persist a named in-memory schedule into `.mystack/console.sqlite` if its handler is serializable (`php` / `url` / `cli`). */
    public static function persistMemorySchedule(string $name): bool {}
    /** Persist or update a cron schedule inside `.mystack/console.sqlite` (`schedules` table). */
    public static function saveSchedule(string $name, string $expression, string $target, array $options = []): array {}
    /** Remove a persisted cron schedule by name. */
    public static function removeSchedule(string $name): bool {}
    /** List both persisted SQLite schedules and runtime-registered PHP schedules. */
    public static function listSchedules(): array {}
    /** Evaluate Cron expression due status cleanly. */
    public static function cronDue(string $expression, int $lastRun, ?int $now = NULL, ?string $tz = NULL): bool {}
    /** Run all due persisted + runtime cron schedules atomically with overlap protection. */
    public static function runSchedules(bool $force = false, int $timeout = 300, string $triggerSource = 'cron', string $onlyName = ''): array {}
    /** Reclaim stale running jobs whose reservation exceeded `$timeoutSeconds`. */
    public static function reclaimStale(int $timeoutSeconds = 900): int {}
    /** Execute one bounded pass of due schedules + pending queued jobs cleanly. */
    public static function tick(array $options = []): array {}
    /** Run a dedicated background worker loop (`--once` or `--daemon` mode) with heartbeat & safety caps. */
    public static function work(array $options = []): array {}
    /** Configure & register an explicit Web Cron URL endpoint (`/cron`, `/{PHCO::pre()}phwk/cron`, etc.). */
    public static function webCron(string $route = '', array $options = []): void {}
    /** Auto-mount configured Web Cron URL during `PHRO::listen()` when Web Cron is enabled and a secret exists. */
    public static function registerRoutes(): int {}
    /** Handle an incoming HTTP Web Cron trigger (`?key=...` or `Authorization: Bearer ...` or `X-PHWK-Key`). */
    public static function handleWebCron(array $options = []): array {}
    /** Get, set, or cryptographically generate the Web Cron secret key (stored in `.mystack/console.sqlite`). */
    public static function secret(?string $newSecret = NULL, bool $regenerate = false): string {}
    /** Return full ready-to-call Web Cron URL for external services like `cron-job.org`. */
    public static function webCronUrl(?string $baseUrl = NULL): string {}
    /** Execute-by-Request shutdown handler: runs non-blocking after response flush on HTTP requests when work exists. */
    public static function onShutdown(): void {}
    /** Get the `cron-job.org` REST API client bound to saved or provided API key. */
    public static function cronJobOrg(?string $apiKey = NULL): \PHWK_CronJobOrg {}
    /** Persist the `cron-job.org` API key in `.mystack/console.sqlite` (never logged). */
    public static function saveCronJobOrgKey(string $apiKey): bool {}
    /** Retrieve stored `cron-job.org` API key (decrypting automatically if encrypted). */
    public static function getCronJobOrgKey(): string {}
    /** Check whether a cron-job.org API key is saved without exposing it. */
    public static function hasCronJobOrgKey(): bool {}
    /** Generate copy-ready System Cron (crontab, systemd timer, or Windows schtasks) commands. */
    public static function systemCronCommand(string $mode = 'crontab'): string {}
    /** Query aggregate queue/schedule/worker status OR one specific Job ID + result. */
    public static function status(?int $jobId = NULL): array {}
    /** Return stored execution result & timing for a completed/failed job ID. */
    public static function result(int $jobId): ?array {}
    /** Return tracked batch progress (0..100%) and summary. */
    public static function batchStatus(string $batchId): ?array {}
    /** Return status counts (`pending`, `running`, `completed`, `failed`). */
    public static function counts(): array {}
    /** Retry one failed job ID or `'all'` failed jobs. */
    public static function retry(string|int $idOrAll = 'all'): int {}
    /** Delete one job row and its stored result cleanly. */
    public static function forget(int $jobId): bool {}
    /** Flush finished/failed/completed/runs/all job history safely. */
    public static function flush(string $scope = 'finished'): int {}
    /** List queued jobs filtered by status or queue. */
    public static function listJobs(string $status = '', int $limit = 50, string $queue = ''): array {}
    /** List dedicated worker instances and heartbeats (optionally only active within 120s). */
    public static function listWorkers(bool $onlyActive = false): array {}
    /** List recent job and cron execution history rows. */
    public static function listRuns(int $limit = 50, string $kind = ''): array {}
    /** Dispatch authenticated DevTools `phwk_*` actions cleanly. */
    public static function studioHandler(array $input): array {}
    /** Render DevTools `Worker` tab HTML markup. */
    public static function studioMarkup(string $dataUrl = ''): string {}
    /** Render scoped DevTools `Worker` CSS. */
    public static function studioCss(): string {}
    /** Render DevTools `Worker` JS controller. */
    public static function studioScript(string $dataUrl = ''): string {}
}

/** Source: library/PHWK.php */
class PHWK_CronExpr {
    /** Validate a cron expression, named alias, or `@every:N` interval (seconds). */
    public static function isValid(string $expr): bool {}
    /** Determine whether a schedule expression is due to run at `$now`. */
    public static function isDue(string $expr, int $lastRun, ?int $now = NULL, ?string $tz = NULL): bool {}
    /** Convert any expression to cron-job.org `JobSchedule` payload arrays. */
    public static function toCronJobOrgSchedule(string $expr, ?string $tz = NULL): array {}
}

/** Source: library/PHWK.php */
class PHWK_CronJobOrg {
    public function __construct(?string $apiKey = NULL, int $timeout = 15) {}
    /** List all cron jobs configured in the cron-job.org account. */
    public function listJobs(): array {}
    /** Retrieve full details for one cron-job.org job ID. */
    public function getJob(int $jobId): array {}
    /** Create a new cron-job.org HTTP job using either `schedule` array or `cron` string. */
    public function createJob(array $spec): array {}
    /** Partially update an existing cron-job.org job ID. */
    public function updateJob(int $jobId, array $patch): array {}
    /** Enable or pause a cron-job.org job ID. */
    public function enableJob(int $jobId, bool $enabled = true): array {}
    /** Permanently delete a cron-job.org job ID. */
    public function deleteJob(int $jobId): array {}
    /** Fetch execution history items for a cron-job.org job ID. */
    public function history(int $jobId): array {}
    /** Fetch detailed headers, body and timing for one history identifier. */
    public function historyItem(int $jobId, string $identifier): array {}
    /** Find an existing job pointing to the same URL or create one automatically. */
    public function syncWebCron(?string $url = NULL, string $cronExpr = '* * * * *', array $options = []): array {}
    /** Execute an authenticated HTTPS request against `https://api.cron-job.org`. */
    public function request(string $method, string $path, array $body = []): array {}
}

/** Source: library/PHWK.php */
class PHWK_Schedule {
    public function __construct(string $name) {}
    /** Prevent overlapping execution for at least `$lockSeconds`. */
    public function withoutOverlapping(int $lockSeconds = 300): self {}
    /** Set an explicit IANA timezone for 5-field cron matching. */
    public function timezone(string $tz): self {}
    /** Enable or disable this schedule dynamically. */
    public function enabled(bool $enabled = true): self {}
    /** Persist this schedule target (for string/array/URL targets) into SQLite. */
    public function persist(): self {}
}

/** Source: library/PHWK.php */
class PHWK_Studio {
    public static function handle(array $input): array {}
    public static function markup(string $dataUrl = ''): string {}
    public static function css(): string {}
    public static function script(string $dataUrl = ''): string {}
}

/** Source: library/PHQR.php */
class QR8BitByte {
    public function __construct($data) {}
    public function write(&$buffer) {}
}

/** Source: library/PHQR.php */
class QRAlphaNum {
    public function __construct($data) {}
    public function write(&$buffer) {}
    public static function getCode($c) {}
}

/** Source: library/PHQR.php */
class QRBitBuffer {
    public function __construct() {}
    public function getBuffer() {}
    public function getLengthInBits() {}
    public function __toString(): string {}
    public function get($index) {}
    public function put($num, $length) {}
    public function putBit($bit) {}
}

/** Source: library/PHQR.php */
class QRCode {
    public function __construct() {}
    public function getTypeNumber() {}
    public function setTypeNumber($typeNumber) {}
    public function getErrorCorrectLevel() {}
    public function setErrorCorrectLevel($errorCorrectLevel) {}
    public function addData($data, $mode = 0) {}
    public function clearData() {}
    public function addDataImpl($qrData) {}
    public function getDataCount() {}
    public function getData($index) {}
    public function isDark($row, $col) {}
    public function getModuleCount() {}
    public function hex2rgb($hex = 0) {}
    public function make() {}
    public function getBestMaskPattern() {}
    public static function createNullArray($length) {}
    public function makeImpl($test, $maskPattern) {}
    public function mapData(&$data, $maskPattern) {}
    public function setupPositionAdjustPattern() {}
    public function setupPositionProbePattern($row, $col) {}
    public function setupTimingPattern() {}
    public function setupTypeNumber($test) {}
    public function setupTypeInfo($test, $maskPattern) {}
    public static function createData($typeNumber, $errorCorrectLevel, $dataArray) {}
    /** / */
    public static function createBytes(&$buffer, &$rsBlocks) {}
    public static function getMinimumQRCode($data, $errorCorrectLevel) {}
    public function createImage($size = 2, $margin = 2, $fg = 0, $bg = 16777215, $bgtrans = false) {}
    public function printHTML($size = '2px') {}
    public function printSVG($size = 2) {}
}

/** Source: library/PHQR.php */
class QRData {
    public function __construct($mode, $data) {}
    public function getMode() {}
    public function getData() {}
    /** / */
    public function getLength() {}
    /** / */
    public function write(&$buffer) {}
    public function getLengthInBits($type) {}
}

/** Source: library/PHQR.php */
class QRKanji {
    public function __construct($data) {}
    public function write(&$buffer) {}
    public function getLength() {}
}

/** Source: library/PHQR.php */
class QRMath {
    public static function init() {}
    public static function createNumArray($length) {}
    public static function glog($n) {}
    public static function gexp($n) {}
}

/** Source: library/PHQR.php */
class QRNumber {
    public function __construct($data) {}
    public function write(&$buffer) {}
    public static function parseInt($s) {}
    public static function parseIntAt($c) {}
}

/** Source: library/PHQR.php */
class QRPolynomial {
    public function __construct($num, $shift = 0) {}
    public function get($index) {}
    public function getLength() {}
    public function __toString(): string {}
    public function toString() {}
    public function toLogString() {}
    /** / */
    public function multiply($e) {}
    /** / */
    public function mod($e) {}
}

/** Source: library/PHQR.php */
class QRRSBlock {
    public function __construct($totalCount, $dataCount) {}
    public function getDataCount() {}
    public function getTotalCount() {}
    public static function getRSBlocks($typeNumber, $errorCorrectLevel) {}
    public static function getRsBlockTable($typeNumber, $errorCorrectLevel) {}
}

/** Source: library/PHQR.php */
class QRUtil {
    public static function getPatternPosition($typeNumber) {}
    public static function getMaxLength($typeNumber, $mode, $errorCorrectLevel) {}
    public static function getErrorCorrectPolynomial($errorCorrectLength) {}
    public static function getMask($maskPattern, $i, $j) {}
    /** / */
    public static function getLostPoint($qrCode) {}
    public static function getMode($s) {}
    public static function isNumber($s) {}
    public static function isAlphaNum($s) {}
    public static function isKanji($s) {}
    public static function toCharCode($s) {}
    public static function getBCHTypeInfo($data) {}
    public static function getBCHTypeNumber($data) {}
    public static function getBCHDigit($data) {}
}

function a(...$a): \PHML {}
function abbr(...$a): \PHML {}
function abbreviation(...$a): \PHML {}
function accordion(...$a): \PHML {}
function action(...$a): \PHML {}
function address(...$a): \PHML {}
function anchor(...$a): \PHML {}
function area(...$a): \PHML {}
function art(...$a): \PHML {}
function article(...$a): \PHML {}
function aside(...$a): \PHML {}
function audio(...$a): \PHML {}
function avatar(...$a): \PHML {}
function b(...$a): \PHML {}
function base(...$a): \PHML {}
function bdi(...$a): \PHML {}
function bdo(...$a): \PHML {}
function bidirectional(...$a): \PHML {}
function bld(...$a): \PHML {}
function block(...$a): \PHML {}
function blockquote(...$a): \PHML {}
function blueprint(...$a): \PHML {}
function body(...$a): \PHML {}
function bold(...$a): \PHML {}
function box(...$a): \PHML {}
function br(...$a): \PHML {}
function bt(...$a): \PHML {}
function btn(...$a): \PHML {}
function bullets(...$a): \PHML {}
function bullet_list(...$a): \PHML {}
function button(...$a): \PHML {}
function c(...$a): \PHML {}
function canvas(...$a): \PHML {}
function caption(...$a): \PHML {}
function cell(...$a): \PHML {}
function chapter(...$a): \PHML {}
function char(...$a): \PHML {}
function choice(...$a): \PHML {}
function chooser(...$a): \PHML {}
function circle(...$a): \PHML {}
function citation(...$a): \PHML {}
function cite(...$a): \PHML {}
function click(...$a): \PHML {}
function clip(...$a): \PHML {}
function cmd(...$a): \PHML {}
function code(...$a): \PHML {}
function col(...$a): \PHML {}
function colgroup(...$a): \PHML {}
function cols(...$a): \PHML {}
function column(...$a): \PHML {}
function cont(...$a): \PHML {}
function container(...$a): \PHML {}
function content(...$a): \PHML {}
function css(...$a): \PHML {}
function css_link(...$a): \PHML {}
function d(...$a): \PHML {}
function data(...$a): \PHML {}
function datalist(...$a): \PHML {}
function datetime(...$a): \PHML {}
function dd(...$a): \PHML {}
function def(...$a): \PHML {}
function definition(...$a): \PHML {}
function definitions(...$a): \PHML {}
function del(...$a): \PHML {}
function deleted(...$a): \PHML {}
function desc(...$a): \PHML {}
function description(...$a): \PHML {}
function description_list(...$a): \PHML {}
function details(...$a): \PHML {}
function dfn(...$a): \PHML {}
function dialog(...$a): \PHML {}
function div(...$a): \PHML {}
function divider(...$a): \PHML {}
function division(...$a): \PHML {}
function dlist(...$a): \PHML {}
function doc(...$a): \PHML {}
function draw(...$a): \PHML {}
function drawer(...$a): \PHML {}
function dropdown(...$a): \PHML {}
function dt(...$a): \PHML {}
function dv(...$a): \PHML {}
function edit(...$a): \PHML {}
function element(...$a): \PHML {}
function em(...$a): \PHML {}
function embed(...$a): \PHML {}
function emphasis(...$a): \PHML {}
function enter(...$a): \PHML {}
function entry(...$a): \PHML {}
function excerpt(...$a): \PHML {}
function expandable(...$a): \PHML {}
function f(...$a): \PHML {}
function feDisplacementMap(...$a): \PHML {}
function feTurbulence(...$a): \PHML {}
function field(...$a): \PHML {}
function fieldset(...$a): \PHML {}
function fig(...$a): \PHML {}
function figcap(...$a): \PHML {}
function figcaption(...$a): \PHML {}
function figure(...$a): \PHML {}
function filter(...$a): \PHML {}
function foot(...$a): \PHML {}
function footer(...$a): \PHML {}
function form(...$a): \PHML {}
function frame(...$a): \PHML {}
function frm(...$a): \PHML {}
function g(...$a): \PHML {}
function gap(...$a): \PHML {}
function gauge(...$a): \PHML {}
function go(...$a): \PHML {}
function graphic(...$a): \PHML {}
function grid(...$a): \PHML {}
function group(...$a): \PHML {}
function h1(...$a): \PHML {}
function h2(...$a): \PHML {}
function h3(...$a): \PHML {}
function h4(...$a): \PHML {}
function h5(...$a): \PHML {}
function h6(...$a): \PHML {}
function head(...$a): \PHML {}
function head1(...$a): \PHML {}
function head2(...$a): \PHML {}
function head3(...$a): \PHML {}
function head4(...$a): \PHML {}
function head5(...$a): \PHML {}
function head6(...$a): \PHML {}
function hgroup(...$a): \PHML {}
function highlight(...$a): \PHML {}
function horizontal_rule(...$a): \PHML {}
function hotspot(...$a): \PHML {}
function hr(...$a): \PHML {}
function href(...$a): \PHML {}
function html(...$a): \PHML {}
function hyperlink(...$a): \PHML {}
function i(...$a): \PHML {}
function icon(...$a): \PHML {}
function iframe(...$a): \PHML {}
function illustration(...$a): \PHML {}
function image(...$a): \PHML {}
function img(...$a): \PHML {}
function import(...$args) {}
function important(...$a): \PHML {}
function in(...$a): \PHML {}
function info(...$a): \PHML {}
function inline(...$a): \PHML {}
function inp(...$a): \PHML {}
function input(...$a): \PHML {}
function ins(...$a): \PHML {}
function inserted(...$a): \PHML {}
function italic(...$a): \PHML {}
function item(...$a): \PHML {}
function javascript(...$a): \PHML {}
function js(...$a): \PHML {}
function kbd(...$a): \PHML {}
function keyboard(...$a): \PHML {}
function label(...$a): \PHML {}
function lbl(...$a): \PHML {}
function legend(...$a): \PHML {}
function li(...$a): \PHML {}
function line(...$a): \PHML {}
function lines(...$a): \PHML {}
function line_break(...$a): \PHML {}
function location(...$a): \PHML {}
function main(...$a): \PHML {}
function map(...$a): \PHML {}
function mark(...$a): \PHML {}
function media(...$a): \PHML {}
function menu(...$a): \PHML {}
function meta(...$a): \PHML {}
function metadata(...$a): \PHML {}
function meter(...$a): \PHML {}
function modal(...$a): \PHML {}
function movie(...$a): \PHML {}
function music(...$a): \PHML {}
function nav(...$a): \PHML {}
function navbar(...$a): \PHML {}
function navigation(...$a): \PHML {}
function newline(...$a): \PHML {}
function node(...$a): \PHML {}
function noscript(...$a): \PHML {}
function note(...$a): \PHML {}
function numbered(...$a): \PHML {}
function object(...$a): \PHML {}
function ol(...$a): \PHML {}
function olist(...$a): \PHML {}
function opt(...$a): \PHML {}
function optgroup(...$a): \PHML {}
function option(...$a): \PHML {}
function options(...$a): \PHML {}
function ordered(...$a): \PHML {}
function orderedList(...$a): \PHML {}
function output(...$a): \PHML {}
function overlay(...$a): \PHML {}
function p(...$a): \PHML {}
function page_header(...$a): \PHML {}
function page_top(...$a): \PHML {}
function panel(...$a): \PHML {}
function para(...$a): \PHML {}
function paragraph(...$a): \PHML {}
function param(...$a): \PHML {}
function part(...$a): \PHML {}
function path(...$a): \PHML {}
function phjs($human) {}
function phml($dsl) {}
function phml_internal_builder(string $tag, ...$args): \PHML {}
function photo(...$a): \PHML {}
function phrase(...$a): \PHML {}
function pic(...$a): \PHML {}
function picker(...$a): \PHML {}
function picture(...$a): \PHML {}
function point(...$a): \PHML {}
function polygon(...$a): \PHML {}
function polyline(...$a): \PHML {}
function popup(...$a): \PHML {}
function post(...$a): \PHML {}
function pre(...$a): \PHML {}
function preformatted(...$a): \PHML {}
function press(...$a): \PHML {}
function progress(...$a): \PHML {}
function push(...$a): \PHML {}
function q(...$a): \PHML {}
function quotation(...$a): \PHML {}
function quote(...$a): \PHML {}
function r(...$a): \PHML {}
function rect(...$a): \PHML {}
function ref(...$a): \PHML {}
function requireDirectory($directory) {}
function resource(...$a): \PHML {}
function result(...$a): \PHML {}
function root(...$a): \PHML {}
function row(...$a): \PHML {}
function rows(...$a): \PHML {}
function rp(...$a): \PHML {}
function rt(...$a): \PHML {}
function ruby(...$a): \PHML {}
function rule(...$a): \PHML {}
function s(...$a): \PHML {}
function samp(...$a): \PHML {}
function script(...$a): \PHML {}
function sec(...$a): \PHML {}
function section(...$a): \PHML {}
function segment(...$a): \PHML {}
function select(...$a): \PHML {}
function selection(...$a): \PHML {}
function separator(...$a): \PHML {}
function sheet(...$a): \PHML {}
function short(...$a): \PHML {}
function sidebar(...$a): \PHML {}
function slot(...$a): \PHML {}
function small(...$a): \PHML {}
function snippet(...$a): \PHML {}
function sound(...$a): \PHML {}
function source(...$a): \PHML {}
function sp(...$a): \PHML {}
function span(...$a): \PHML {}
function spreadsheet(...$a): \PHML {}
function statement(...$a): \PHML {}
function steps(...$a): \PHML {}
function story(...$a): \PHML {}
function strike(...$a): \PHML {}
function strikethrough(...$a): \PHML {}
function strong(...$a): \PHML {}
function style(...$a): \PHML {}
function stylesheet(...$a): \PHML {}
function style_link(...$a): \PHML {}
function sub(...$a): \PHML {}
function submit(...$a): \PHML {}
function subscript(...$a): \PHML {}
function subtitle(...$a): \PHML {}
function summary(...$a): \PHML {}
function sup(...$a): \PHML {}
function superscript(...$a): \PHML {}
function svg(...$a): \PHML {}
function syntax(...$a): \PHML {}
function ta(...$a): \PHML {}
function table(...$a): \PHML {}
function tbl(...$a): \PHML {}
function tbody(...$a): \PHML {}
function td(...$a): \PHML {}
function template(...$a): \PHML {}
function term(...$a): \PHML {}
function text(...$a): \PHML {}
function textarea(...$a): \PHML {}
function textbox(...$a): \PHML {}
function tfoot(...$a): \PHML {}
function th(...$a): \PHML {}
function thead(...$a): \PHML {}
function thumb(...$a): \PHML {}
function tiny(...$a): \PHML {}
function title(...$a): \PHML {}
function title1(...$a): \PHML {}
function title2(...$a): \PHML {}
function title3(...$a): \PHML {}
function title4(...$a): \PHML {}
function title5(...$a): \PHML {}
function title6(...$a): \PHML {}
function tjs($dsl) {}
function tmp(...$a): \PHML {}
function tmpl(...$a): \PHML {}
function to(...$a): \PHML {}
function tpl(...$a): \PHML {}
function tr(...$a): \PHML {}
function track(...$a): \PHML {}
function trigger(...$a): \PHML {}
function txt(...$a): \PHML {}
function u(...$a): \PHML {}
function ul(...$a): \PHML {}
function ulist(...$a): \PHML {}
function underline(...$a): \PHML {}
function unordered(...$a): \PHML {}
function uri(...$a): \PHML {}
function url(...$a): \PHML {}
function variable(...$a): \PHML {}
function vector(...$a): \PHML {}
function vertical_divider(...$a): \PHML {}
function vertical_line(...$a): \PHML {}
function vertical_rule(...$a): \PHML {}
function vid(...$a): \PHML {}
function video(...$a): \PHML {}
function visual(...$a): \PHML {}
function vline(...$a): \PHML {}
function vr(...$a): \PHML {}
function wbr(...$a): \PHML {}
function word(...$a): \PHML {}
function wrap(...$a): \PHML {}
function wrapper(...$a): \PHML {}
function zone(...$a): \PHML {}
function _a(...$a): \PHML {}
function _abbr(...$a): \PHML {}
function _abbreviation(...$a): \PHML {}
function _accordion(...$a): \PHML {}
function _action(...$a): \PHML {}
function _address(...$a): \PHML {}
function _anchor(...$a): \PHML {}
function _area(...$a): \PHML {}
function _art(...$a): \PHML {}
function _article(...$a): \PHML {}
function _aside(...$a): \PHML {}
function _audio(...$a): \PHML {}
function _avatar(...$a): \PHML {}
function _b(...$a): \PHML {}
function _base(...$a): \PHML {}
function _bdi(...$a): \PHML {}
function _bdo(...$a): \PHML {}
function _bidirectional(...$a): \PHML {}
function _bld(...$a): \PHML {}
function _block(...$a): \PHML {}
function _blockquote(...$a): \PHML {}
function _blueprint(...$a): \PHML {}
function _body(...$a): \PHML {}
function _bold(...$a): \PHML {}
function _box(...$a): \PHML {}
function _br(...$a): \PHML {}
function _break(...$a): \PHML {}
function _bt(...$a): \PHML {}
function _btn(...$a): \PHML {}
function _bullets(...$a): \PHML {}
function _bullet_list(...$a): \PHML {}
function _button(...$a): \PHML {}
function _c(...$a): \PHML {}
function _canvas(...$a): \PHML {}
function _caption(...$a): \PHML {}
function _cell(...$a): \PHML {}
function _chapter(...$a): \PHML {}
function _char(...$a): \PHML {}
function _choice(...$a): \PHML {}
function _chooser(...$a): \PHML {}
function _circle(...$a): \PHML {}
function _citation(...$a): \PHML {}
function _cite(...$a): \PHML {}
function _click(...$a): \PHML {}
function _clip(...$a): \PHML {}
function _cmd(...$a): \PHML {}
function _code(...$a): \PHML {}
function _col(...$a): \PHML {}
function _colgroup(...$a): \PHML {}
function _cols(...$a): \PHML {}
function _column(...$a): \PHML {}
function _cont(...$a): \PHML {}
function _container(...$a): \PHML {}
function _content(...$a): \PHML {}
function _css(...$a): \PHML {}
function _css_link(...$a): \PHML {}
function _d(...$a): \PHML {}
function _data(...$a): \PHML {}
function _datalist(...$a): \PHML {}
function _datetime(...$a): \PHML {}
function _dd(...$a): \PHML {}
function _def(...$a): \PHML {}
function _definition(...$a): \PHML {}
function _definitions(...$a): \PHML {}
function _del(...$a): \PHML {}
function _deleted(...$a): \PHML {}
function _desc(...$a): \PHML {}
function _description(...$a): \PHML {}
function _description_list(...$a): \PHML {}
function _details(...$a): \PHML {}
function _dfn(...$a): \PHML {}
function _dialog(...$a): \PHML {}
function _div(...$a): \PHML {}
function _divider(...$a): \PHML {}
function _division(...$a): \PHML {}
function _dl(...$a): \PHML {}
function _dlist(...$a): \PHML {}
function _doc(...$a): \PHML {}
function _draw(...$a): \PHML {}
function _drawer(...$a): \PHML {}
function _dropdown(...$a): \PHML {}
function _dt(...$a): \PHML {}
function _dv(...$a): \PHML {}
function _edit(...$a): \PHML {}
function _element(...$a): \PHML {}
function _em(...$a): \PHML {}
function _embed(...$a): \PHML {}
function _emphasis(...$a): \PHML {}
function _enter(...$a): \PHML {}
function _entry(...$a): \PHML {}
function _excerpt(...$a): \PHML {}
function _expandable(...$a): \PHML {}
function _f(...$a): \PHML {}
function _feDisplacementMap(...$a): \PHML {}
function _feTurbulence(...$a): \PHML {}
function _field(...$a): \PHML {}
function _fieldset(...$a): \PHML {}
function _fig(...$a): \PHML {}
function _figcap(...$a): \PHML {}
function _figcaption(...$a): \PHML {}
function _figure(...$a): \PHML {}
function _filter(...$a): \PHML {}
function _foot(...$a): \PHML {}
function _footer(...$a): \PHML {}
function _form(...$a): \PHML {}
function _frame(...$a): \PHML {}
function _frm(...$a): \PHML {}
function _g(...$a): \PHML {}
function _gap(...$a): \PHML {}
function _gauge(...$a): \PHML {}
function _go(...$a): \PHML {}
function _graphic(...$a): \PHML {}
function _grid(...$a): \PHML {}
function _group(...$a): \PHML {}
function _h1(...$a): \PHML {}
function _h2(...$a): \PHML {}
function _h3(...$a): \PHML {}
function _h4(...$a): \PHML {}
function _h5(...$a): \PHML {}
function _h6(...$a): \PHML {}
function _head(...$a): \PHML {}
function _head1(...$a): \PHML {}
function _head2(...$a): \PHML {}
function _head3(...$a): \PHML {}
function _head4(...$a): \PHML {}
function _head5(...$a): \PHML {}
function _head6(...$a): \PHML {}
function _header(...$a): \PHML {}
function _hgroup(...$a): \PHML {}
function _highlight(...$a): \PHML {}
function _horizontal_rule(...$a): \PHML {}
function _hotspot(...$a): \PHML {}
function _hr(...$a): \PHML {}
function _href(...$a): \PHML {}
function _html(...$a): \PHML {}
function _hyperlink(...$a): \PHML {}
function _i(...$a): \PHML {}
function _icon(...$a): \PHML {}
function _iframe(...$a): \PHML {}
function _illustration(...$a): \PHML {}
function _image(...$a): \PHML {}
function _img(...$a): \PHML {}
function _important(...$a): \PHML {}
function _in(...$a): \PHML {}
function _info(...$a): \PHML {}
function _inline(...$a): \PHML {}
function _inp(...$a): \PHML {}
function _input(...$a): \PHML {}
function _ins(...$a): \PHML {}
function _inserted(...$a): \PHML {}
function _italic(...$a): \PHML {}
function _item(...$a): \PHML {}
function _javascript(...$a): \PHML {}
function _js(...$a): \PHML {}
function _kbd(...$a): \PHML {}
function _key(...$a): \PHML {}
function _keyboard(...$a): \PHML {}
function _label(...$a): \PHML {}
function _lbl(...$a): \PHML {}
function _legend(...$a): \PHML {}
function _li(...$a): \PHML {}
function _line(...$a): \PHML {}
function _lines(...$a): \PHML {}
function _line_break(...$a): \PHML {}
function _link(...$a): \PHML {}
function _list(...$a): \PHML {}
function _location(...$a): \PHML {}
function _main(...$a): \PHML {}
function _map(...$a): \PHML {}
function _mark(...$a): \PHML {}
function _media(...$a): \PHML {}
function _menu(...$a): \PHML {}
function _meta(...$a): \PHML {}
function _metadata(...$a): \PHML {}
function _meter(...$a): \PHML {}
function _modal(...$a): \PHML {}
function _movie(...$a): \PHML {}
function _music(...$a): \PHML {}
function _nav(...$a): \PHML {}
function _navbar(...$a): \PHML {}
function _navigation(...$a): \PHML {}
function _newline(...$a): \PHML {}
function _node(...$a): \PHML {}
function _noscript(...$a): \PHML {}
function _note(...$a): \PHML {}
function _numbered(...$a): \PHML {}
function _object(...$a): \PHML {}
function _ol(...$a): \PHML {}
function _olist(...$a): \PHML {}
function _opt(...$a): \PHML {}
function _optgroup(...$a): \PHML {}
function _option(...$a): \PHML {}
function _options(...$a): \PHML {}
function _ordered(...$a): \PHML {}
function _orderedList(...$a): \PHML {}
function _output(...$a): \PHML {}
function _overlay(...$a): \PHML {}
function _p(...$a): \PHML {}
function _page_header(...$a): \PHML {}
function _page_top(...$a): \PHML {}
function _panel(...$a): \PHML {}
function _para(...$a): \PHML {}
function _paragraph(...$a): \PHML {}
function _param(...$a): \PHML {}
function _part(...$a): \PHML {}
function _path(...$a): \PHML {}
function _photo(...$a): \PHML {}
function _phrase(...$a): \PHML {}
function _pic(...$a): \PHML {}
function _picker(...$a): \PHML {}
function _picture(...$a): \PHML {}
function _point(...$a): \PHML {}
function _polygon(...$a): \PHML {}
function _polyline(...$a): \PHML {}
function _popup(...$a): \PHML {}
function _post(...$a): \PHML {}
function _pre(...$a): \PHML {}
function _preformatted(...$a): \PHML {}
function _press(...$a): \PHML {}
function _progress(...$a): \PHML {}
function _push(...$a): \PHML {}
function _q(...$a): \PHML {}
function _quotation(...$a): \PHML {}
function _quote(...$a): \PHML {}
function _r(...$a): \PHML {}
function _rect(...$a): \PHML {}
function _ref(...$a): \PHML {}
function _resource(...$a): \PHML {}
function _result(...$a): \PHML {}
function _root(...$a): \PHML {}
function _row(...$a): \PHML {}
function _rows(...$a): \PHML {}
function _rp(...$a): \PHML {}
function _rt(...$a): \PHML {}
function _ruby(...$a): \PHML {}
function _rule(...$a): \PHML {}
function _s(...$a): \PHML {}
function _samp(...$a): \PHML {}
function _script(...$a): \PHML {}
function _sec(...$a): \PHML {}
function _section(...$a): \PHML {}
function _segment(...$a): \PHML {}
function _select(...$a): \PHML {}
function _selection(...$a): \PHML {}
function _separator(...$a): \PHML {}
function _sheet(...$a): \PHML {}
function _short(...$a): \PHML {}
function _sidebar(...$a): \PHML {}
function _slot(...$a): \PHML {}
function _small(...$a): \PHML {}
function _snippet(...$a): \PHML {}
function _sound(...$a): \PHML {}
function _source(...$a): \PHML {}
function _sp(...$a): \PHML {}
function _span(...$a): \PHML {}
function _spreadsheet(...$a): \PHML {}
function _statement(...$a): \PHML {}
function _steps(...$a): \PHML {}
function _story(...$a): \PHML {}
function _strike(...$a): \PHML {}
function _strikethrough(...$a): \PHML {}
function _strong(...$a): \PHML {}
function _style(...$a): \PHML {}
function _stylesheet(...$a): \PHML {}
function _style_link(...$a): \PHML {}
function _sub(...$a): \PHML {}
function _submit(...$a): \PHML {}
function _subscript(...$a): \PHML {}
function _subtitle(...$a): \PHML {}
function _summary(...$a): \PHML {}
function _sup(...$a): \PHML {}
function _superscript(...$a): \PHML {}
function _svg(...$a): \PHML {}
function _syntax(...$a): \PHML {}
function _ta(...$a): \PHML {}
function _table(...$a): \PHML {}
function _tbl(...$a): \PHML {}
function _tbody(...$a): \PHML {}
function _td(...$a): \PHML {}
function _template(...$a): \PHML {}
function _term(...$a): \PHML {}
function _text(...$a): \PHML {}
function _textarea(...$a): \PHML {}
function _textbox(...$a): \PHML {}
function _tfoot(...$a): \PHML {}
function _th(...$a): \PHML {}
function _thead(...$a): \PHML {}
function _thumb(...$a): \PHML {}
function _time(...$a): \PHML {}
function _tiny(...$a): \PHML {}
function _title(...$a): \PHML {}
function _title1(...$a): \PHML {}
function _title2(...$a): \PHML {}
function _title3(...$a): \PHML {}
function _title4(...$a): \PHML {}
function _title5(...$a): \PHML {}
function _title6(...$a): \PHML {}
function _tmp(...$a): \PHML {}
function _tmpl(...$a): \PHML {}
function _to(...$a): \PHML {}
function _tpl(...$a): \PHML {}
function _tr(...$a): \PHML {}
function _track(...$a): \PHML {}
function _trigger(...$a): \PHML {}
function _txt(...$a): \PHML {}
function _u(...$a): \PHML {}
function _ul(...$a): \PHML {}
function _ulist(...$a): \PHML {}
function _underline(...$a): \PHML {}
function _unordered(...$a): \PHML {}
function _uri(...$a): \PHML {}
function _url(...$a): \PHML {}
function _var(...$a): \PHML {}
function _variable(...$a): \PHML {}
function _vector(...$a): \PHML {}
function _vertical_divider(...$a): \PHML {}
function _vertical_line(...$a): \PHML {}
function _vertical_rule(...$a): \PHML {}
function _vid(...$a): \PHML {}
function _video(...$a): \PHML {}
function _visual(...$a): \PHML {}
function _vline(...$a): \PHML {}
function _vr(...$a): \PHML {}
function _wbr(...$a): \PHML {}
function _word(...$a): \PHML {}
function _wrap(...$a): \PHML {}
function _wrapper(...$a): \PHML {}
function _zone(...$a): \PHML {}
