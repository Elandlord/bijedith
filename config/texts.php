<?php

return [
    'home_title' => [
        'label'    => 'Homepage: titel',
        'rows'     => 1,
        'required' => true,
        'default'  => 'Welkom bij Edith',
    ],
    'home_intro' => [
        'label'    => 'Homepage: welkomsttekst',
        'hint'     => 'Een lege regel begint een nieuwe alinea.',
        'rows'     => 14,
        'required' => true,
        'default'  => implode("\n\n", [
            'Al meer dan 25 jaar werk ik met veel passie als pedicure en medisch pedicure. In mijn salon staan kwaliteit, hygiëne en persoonlijke aandacht centraal. Ik vind het belangrijk dat iedereen zich op zijn gemak voelt en met verzorgde, gezonde voeten de deur uitgaat.',
            'In mijn salon in Lichtenvoorde ben je van harte welkom voor professionele pedicurebehandelingen, gespecialiseerde voetzorg en heerlijke ontspannende spa-arrangementen. Of je nu komt voor een medische behandeling of een moment van ontspanning: jouw voeten krijgen de aandacht die ze verdienen.',
            'Medische voetbehandelingen kunnen in veel gevallen worden vergoed via de zorgverzekering. De podotherapeut heeft hierin een coördinerende rol.',
            'Daarnaast werk ik ambulant voor bewoners van Careaz in Lichtenvoorde, zodat ook zij de juiste en professionele voetzorg kunnen ontvangen.',
            'Gun je voeten de zorg die ze verdienen – ik help je graag verder.',
        ]),
    ],
    'capacity_notice' => [
        'label'    => 'Melding over nieuwe klanten',
        'hint'     => 'Staat op de homepage, bij de tarieven en bij contact. Maak dit veld leeg om de melding te verbergen.',
        'rows'     => 3,
        'required' => false,
        'default'  => 'De salon heeft geen ruimte voor nieuwe vaste klanten. Voor een korte incidentele behandeling kunt u een afspraak plannen middels het online boekingsysteem.',
    ],
    'treatments_intro' => [
        'label'    => 'Behandelingen: inleiding',
        'rows'     => 2,
        'required' => true,
        'default'  => 'Hieronder zie je een selectie van behandelingen.',
    ],
    'general_advice' => [
        'label'    => 'Behandelingen: algemene adviezen',
        'hint'     => 'Zet elk advies op een eigen regel.',
        'rows'     => 10,
        'required' => true,
        'default'  => implode("\n", [
            'Was je voeten dagelijks met lauw water en weinig zeep.',
            'Droog goed af, vooral tussen de tenen.',
            'Knip de nagels recht af.',
            'Smeer de voeten regelmatig in, maar niet tussen de tenen.',
            'Draag schone katoenen sokken zonder knellende naden.',
            'Zorg voor goed passende schoenen van natuurlijk materiaal.',
            'Controleer de binnenkant van schoenen op oneffenheden.',
            'Wissel indien mogelijk dagelijks van schoenen.',
            'Pak voldoende beweging voor een betere doorbloeding.',
        ]),
    ],
    'shoe_advice' => [
        'label'    => 'Behandelingen: advies bij aankoop schoenen',
        'hint'     => 'Zet elk advies op een eigen regel.',
        'rows'     => 6,
        'required' => true,
        'default'  => implode("\n", [
            'Koop nieuwe schoenen bij voorkeur in de namiddag.',
            'Laat de maat van je voeten regelmatig opmeten.',
            'Een schoen moet direct prettig zitten; neem aangemeten zolen mee.',
            'Let op stiksels en naden ter hoogte van de voorvoet.',
        ]),
    ],
    'spa_intro' => [
        'label'    => 'Spa-arrangementen: inleiding',
        'rows'     => 3,
        'required' => true,
        'default'  => 'Leuk om te geven, geweldig om te krijgen. Welke spa-behandeling je ook kiest, je loopt ontspannen de deur uit.',
    ],
    'prices_intro' => [
        'label'    => 'Tarieven: inleiding',
        'rows'     => 2,
        'required' => true,
        'default'  => 'Overzicht van alle behandelingen en bijbehorende kosten.',
    ],
    'contact_description' => [
        'label'    => 'Contact: omschrijving van de salon',
        'rows'     => 3,
        'required' => true,
        'default'  => 'Pedicurepraktijk in Lichtenvoorde voor allround pedicurebehandelingen, gespecialiseerde voetzorg en ontspannende spa-arrangementen.',
    ],
    'footer_description' => [
        'label'    => 'Onderaan elke pagina: omschrijving van de salon',
        'rows'     => 3,
        'required' => true,
        'default'  => 'Bij Edith is een pedicurepraktijk in Lichtenvoorde voor allround pedicurebehandelingen, gespecialiseerde voetzorg en ontspannende spa-arrangementen.',
    ],
];
