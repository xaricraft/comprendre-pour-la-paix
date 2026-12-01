<?php
// Les 10 questions du quiz. Chaque réponse est sourcée sur une page du site.
// "bonne_reponse" = position de la bonne réponse dans "choix" (0 = première).
$questions = [
    [
        'question' => 'Quelle résolution de l\'ONU recommande, le 29 novembre 1947, le partage de la Palestine en un État arabe et un État juif ?',
        'choix' => [
            'Résolution 194',
            'Résolution 181',
            'Résolution 242',
            'Résolution 2803',
        ],
        'bonne_reponse' => 1,
        'explication' => 'La résolution 181 (II) de l\'Assemblée générale recommande deux États et un régime international pour Jérusalem.',
        'source' => 'https://www.un.org/unispal/?p=185393',
    ],
    [
        'question' => 'Quelle résolution du Conseil de sécurité, adoptée à l\'unanimité en novembre 1967, est résumée par la formule « terre contre paix » ?',
        'choix' => [
            'Résolution 181',
            'Résolution 194',
            'Résolution 242',
            'Résolution 2803',
        ],
        'bonne_reponse' => 2,
        'explication' => 'La résolution 242 a été adoptée après la guerre de 1967 et sert de référence aux négociations ultérieures.',
        'source' => 'https://www.un.org/unispal/historical-timeline/',
    ],
    [
        'question' => 'Selon le Secrétaire général de l\'ONU, combien de personnes ont été enlevées et emmenées à Gaza comme otages le 7 octobre 2023 ?',
        'choix' => [
            '251',
            '151',
            '351',
            '51',
        ],
        'bonne_reponse' => 0,
        'explication' => 'Le Secrétaire général de l\'ONU cite 251 personnes enlevées, et plus de 1 200 Israéliens et ressortissants étrangers tués.',
        'source' => 'https://www.un.org/unispal/document/secretary-generals-message-marking-three-years-since-the-attacks-of-7-october-2023/',
    ],
    [
        'question' => 'En quelle année le Hamas a-t-il pris le contrôle armé de la bande de Gaza ?',
        'choix' => [
            '1993',
            '2005',
            '2023',
            '2007',
        ],
        'bonne_reponse' => 3,
        'explication' => 'Le Hamas, vainqueur des élections législatives de janvier 2006, prend le contrôle armé de Gaza en 2007. Israël impose ensuite un blocus.',
        'source' => 'https://www.un.org/unispal/historical-timeline/',
    ],
    [
        'question' => 'Quelle juridiction juge des personnes accusées de génocide, de crimes contre l\'humanité ou de crimes de guerre ?',
        'choix' => [
            'Le Conseil de sécurité',
            'L\'Assemblée générale de l\'ONU',
            'La Cour pénale internationale (CPI)',
            'La Cour internationale de justice (CIJ)',
        ],
        'bonne_reponse' => 2,
        'explication' => 'La CPI juge des individus. La CIJ, elle, règle des différends entre États.',
        'source' => 'https://www.icc-cpi.int/about/the-court',
    ],
    [
        'question' => 'Dans l\'affaire Afrique du Sud c. Israël, la CIJ s\'est-elle prononcée sur l\'existence d\'un génocide ?',
        'choix' => [
            'Non : elle a seulement indiqué des mesures conservatoires et la procédure se poursuit',
            'Oui, elle a conclu à un génocide',
            'Oui, elle a écarté l\'accusation de génocide',
            'L\'affaire a été retirée',
        ],
        'bonne_reponse' => 0,
        'explication' => 'Les mesures conservatoires sont provisoires. La Cour n\'a pas jugé le fond de l\'affaire.',
        'source' => 'https://www.icj-cij.org/case/192',
    ],
    [
        'question' => 'Que signifie un mandat d\'arrêt de la CPI émis contre une personne ?',
        'choix' => [
            'Elle a été condamnée par la Cour',
            'Elle n\'a pas été jugée : un mandat n\'est pas une condamnation',
            'Elle a été acquittée',
            'Son pays a été condamné',
        ],
        'bonne_reponse' => 1,
        'explication' => 'Les personnes visées sont présumées responsables des faits reprochés, mais elles n\'ont pas été jugées.',
        'source' => 'https://news.un.org/en/story/2024/11/1157286',
    ],
    [
        'question' => 'Quels pays se sont abstenus lors du vote de la résolution 2803 du Conseil de sécurité, le 17 novembre 2025 ?',
        'choix' => [
            'La France et le Royaume-Uni',
            'Les États-Unis et la Chine',
            'La Russie et la France',
            'La Chine et la Russie',
        ],
        'bonne_reponse' => 3,
        'explication' => 'La résolution a été adoptée par 13 voix pour, aucune contre et deux abstentions : la Chine et la Russie.',
        'source' => 'https://news.un.org/en/story/2025/11/1166391',
    ],
    [
        'question' => 'À quelle date le cessez-le-feu entre Israël et le Hamas, négocié sous l\'égide des États-Unis, est-il entré en vigueur ?',
        'choix' => [
            'Le 7 octobre 2023',
            'Le 10 octobre 2025',
            'Le 17 novembre 2025',
            'Le 29 septembre 2025',
        ],
        'bonne_reponse' => 1,
        'explication' => 'Le cessez-le-feu est entré en vigueur le 10 octobre 2025. Chaque camp accuse l\'autre de le violer.',
        'source' => 'https://gulfnews.com/world/mena/death-toll-from-gaza-war-surpasses-70000-health-ministry-1.500364057',
    ],
    [
        'question' => 'Quel outil permet de retrouver des publications plus anciennes d\'une image ou d\'une capture d\'écran de vidéo ?',
        'choix' => [
            'La recherche inversée d\'image',
            'Le nombre de partages',
            'Le nombre de « j\'aime »',
            'Le format de la vidéo',
        ],
        'bonne_reponse' => 0,
        'explication' => 'La recherche inversée d\'image aide à repérer les images recyclées d\'un autre conflit ou d\'une autre période.',
        'source' => 'https://www.bellingcat.com/resources/2023/10/26/separating-fact-from-fiction-on-social-media-in-times-of-conflict/',
    ],
];
