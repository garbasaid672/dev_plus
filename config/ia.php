<?php

return [

    // Clé API fournie par le service choisi (OpenAI, Anthropic, etc.)
    'api_key' => env('OPENAI_API_KEY'),

    // Modèle par défaut à utiliser
    'model' => env('IA_DEFAULT_MODEL', 'gpt-4o-mini'),

    // Paramètres de génération par défaut
    'temperature' => env('IA_TEMPERATURE', 0.7),
    'max_tokens' => env('IA_MAX_TOKENS', 500),

    // Options supplémentaires (ex : presence_penalty, frequency_penalty …)
    'options' => [

        // Vous pouvez y ajouter d’autres paramètres selon votre fournisseur
    ],

];
