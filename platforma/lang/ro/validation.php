<?php

// Mesajele de validare în română, pentru formularele din panou care nu au mesaje proprii.
return [
    'accepted' => 'Câmpul „:attribute” trebuie bifat.',
    'array' => 'Câmpul „:attribute” nu are formatul așteptat.',
    'boolean' => 'Câmpul „:attribute” trebuie să fie da sau nu.',
    'confirmed' => 'Confirmarea pentru „:attribute” nu coincide.',
    'current_password' => 'Parola actuală nu este corectă.',
    'date' => 'Câmpul „:attribute” trebuie să fie o dată validă.',
    'email' => 'Câmpul „:attribute” trebuie să fie o adresă de email validă.',
    'exists' => 'Valoarea aleasă pentru „:attribute” nu există.',
    'file' => 'Câmpul „:attribute” trebuie să fie un fișier.',
    'image' => 'Câmpul „:attribute” trebuie să fie o imagine.',
    'in' => 'Valoarea aleasă pentru „:attribute” nu este permisă.',
    'integer' => 'Câmpul „:attribute” trebuie să fie un număr întreg.',
    'json' => 'Câmpul „:attribute” trebuie să fie JSON valid.',
    'max' => [
        'numeric' => 'Câmpul „:attribute” poate fi cel mult :max.',
        'file' => 'Fișierul „:attribute” poate avea cel mult :max KB.',
        'string' => 'Câmpul „:attribute” poate avea cel mult :max caractere.',
        'array' => 'Câmpul „:attribute” poate avea cel mult :max elemente.',
    ],
    'mimes' => 'Fișierul „:attribute” trebuie să fie de tipul: :values.',
    'min' => [
        'numeric' => 'Câmpul „:attribute” trebuie să fie cel puțin :min.',
        'file' => 'Fișierul „:attribute” trebuie să aibă cel puțin :min KB.',
        'string' => 'Câmpul „:attribute” trebuie să aibă cel puțin :min caractere.',
        'array' => 'Câmpul „:attribute” trebuie să aibă cel puțin :min elemente.',
    ],
    'numeric' => 'Câmpul „:attribute” trebuie să fie un număr.',
    'regex' => 'Câmpul „:attribute” nu are formatul așteptat.',
    'required' => 'Completați câmpul „:attribute”.',
    'required_if' => 'Completați câmpul „:attribute” (obligatoriu pentru opțiunea aleasă).',
    'required_with' => 'Completați câmpul „:attribute”.',
    'same' => 'Câmpurile „:attribute” și „:other” trebuie să coincidă.',
    'string' => 'Câmpul „:attribute” trebuie să fie text.',
    'unique' => 'Valoarea din „:attribute” este deja folosită.',
    'url' => 'Câmpul „:attribute” trebuie să fie o adresă web validă.',

    'custom' => [
        'seed_urls' => [
            'required_if' => 'Pentru sursa „Listă de site-uri” lipiți adresele site-urilor de analizat, câte una pe rând (de ex. https://www.firma.ro). Pentru căutare automată, alegeți sursa „Căutare cu AI” (folosește cheia Claude din Administrare → Asistent AI).',
        ],
    ],

    'attributes' => [
        'name' => 'Nume', 'email' => 'Email', 'password' => 'Parolă', 'countries' => 'Țări', 'provider' => 'Sursa',
        'seed_urls' => 'Site-uri oficiale de analizat', 'max_results' => 'Număr maxim de rezultate', 'profile' => 'Profil',
        'title' => 'Titlu', 'slug' => 'Adresă', 'value' => 'Valoare', 'source' => 'Sursa informației', 'review_due_at' => 'Data de revizie',
        'code' => 'Cod', 'phone' => 'Telefon', 'description' => 'Descriere', 'subject' => 'Subiect', 'body' => 'Conținut',
    ],
];
