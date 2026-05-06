<?php

return [
    // ------------------------
    'welcome_message' => [
        'from' => 'OGameX',
        'subject' => 'Bienvenue sur OGameX !',
        'body' => 'Salutations Empereur :player !

Félicitations pour le début de votre illustre carrière. Je serai là pour vous guider lors de vos premiers pas.

Sur la gauche, vous pouvez voir le menu qui vous permet de superviser et de gouverner votre empire galactique.

Vous avez déjà vu la Vue d’ensemble. Les Ressources et les Installations vous permettent de construire des bâtiments pour vous aider à étendre votre empire. Commencez par construire une Centrale Solaire pour récolter l’énergie nécessaire à vos mines.

Ensuite, développez votre Mine de métal et votre Mine de cristal pour produire des ressources vitales. Sinon, n’hésitez pas à explorer par vous-même. Vous vous sentirez bientôt chez vous, j’en suis sûr.

Vous pouvez trouver plus d’aide, de conseils et de tactiques ici :

Chat Discord : Serveur Discord
Forum : Forum OGameX
Support : Support du jeu

Vous ne trouverez les annonces actuelles et les changements apportés au jeu que sur les forums.


Maintenant, vous êtes prêt pour l’avenir. Bonne chance !

Ce message sera supprimé dans 7 jours.',
    ],

    // ------------------------
    'return_of_fleet_with_resources' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Retour d’une flotte',
        'body' => 'Votre flotte revient de :from vers :to et a livré ses marchandises :

Métal : :metal
Cristal : :crystal
Deutérium : :deuterium',
    ],

    // ------------------------
    'return_of_fleet' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Retour d’une flotte',
        'body' => 'Votre flotte revient de :from vers :to.

La flotte ne livre aucune marchandise.',
        ],

    // ------------------------
    'fleet_deployment_with_resources' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Retour d’une flotte',
        'body' => 'L’une de vos flottes de :from a atteint :to et a livré ses marchandises :

Métal : :metal
Cristal : :crystal
Deutérium : :deuterium',
    ],

    // ------------------------
    'fleet_deployment' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Retour d’une flotte',
        'body' => 'L’une de vos flottes de :from a atteint :to. La flotte ne livre aucune marchandise.',
        ],

    // ------------------------
    'transport_arrived' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Arrivée sur une planète',
        'body' => 'Votre flotte de :from atteint :to et livre ses marchandises :
Métal : :metal Cristal : :crystal Deutérium : :deuterium',
        ],

    // ------------------------
    'transport_received' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Flotte entrante',
        'body' => 'Une flotte entrante de :from a atteint votre planète :to et a livré ses marchandises :
Métal : :metal Cristal : :crystal Deutérium : :deuterium',
    ],

    // ------------------------
    'colony_established' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Rapport de colonisation',
        'body' => 'La flotte est arrivée aux coordonnées assignées :coordinates, y a trouvé une nouvelle planète et commence immédiatement à la développer.',
    ],

    // ------------------------
    'colony_establish_fail_astrophysics' => [
        'from' => 'Colons',
        'subject' => 'Rapport de colonisation',
        'body' => 'La flotte est arrivée aux coordonnées assignées :coordinates et constate que la planète est viable pour la colonisation. Peu après avoir commencé le développement, les colons réalisent que leurs connaissances en astrophysique ne sont pas suffisantes pour achever la colonisation d’une nouvelle planète.',
    ],

    // ------------------------
    'espionage_report' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Rapport d’espionnage de :planet',
    ],

    // ------------------------
    'espionage_detected' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Rapport d’espionnage de la planète :planet',
        'body' => "Une flotte étrangère de la planète :planet (:attacker_name) a été aperçue près de votre planète\n:defender\nProbabilité de contre-espionnage : :chance%",
    ],

    // ------------------------
    'battle_report' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Rapport de combat : :planet',
    ],

      // ------------------------
    'fleet_lost_contact' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Le contact avec la flotte d’attaque a été perdu. :coordinates',
        'body' => '(Cela signifie qu’elle a été détruite au premier tour.)',
    ],

    // ------------------------
    'debris_field_harvest' => [
        'from' => 'Flotte',
        'subject' => 'Rapport de recyclage du CDR aux coordonnées :coordinates',
        'body' => 'Vos :ship_name (:ship_amount vaisseaux) ont une capacité de stockage totale de :storage_capacity. À la cible :to, :metal de Métal, :crystal de Cristal et :deuterium de Deutérium flottent dans l’espace. Vous avez récolté :harvested_metal de Métal, :harvested_crystal de Cristal et :harvested_deuterium de Deutérium.',
    ],

    // ------------------------
    // Expedition generic message parts
    'expedition_resources_captured' => ':resource_type :resource_amount ont été capturés.',
    'expedition_units_captured' => 'Les vaisseaux suivants font désormais partie de la flotte :',

    'expedition_unexplored_statement' => 'Entrée du journal de bord de l’officier de communication : Il semble que cette partie de l’univers n’ait pas encore été explorée.',

    // Expedition Failed
    'expedition_failed' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionFailed class.
        'body' => [
            '1' => 'En raison d’une défaillance des ordinateurs centraux du vaisseau amiral, la mission d’expédition a dû être interrompue. Malheureusement, à cause de ce dysfonctionnement informatique, la flotte rentre bredouille.',
            '2' => 'Votre expédition a failli heurter le champ de gravitation d’une étoile à neutrons et a eu besoin de temps pour s’en libérer. En conséquence, une grande quantité de deutérium a été consommée et la flotte d’expédition a dû revenir sans aucun résultat.',
            '3' => 'Pour des raisons inconnues, le saut de l’expédition a totalement échoué. Elle a failli atterrir au cœur d’un soleil. Heureusement, elle a atterri dans un système connu, mais le saut de retour prendra plus de temps que prévu.',
            '4' => 'Une défaillance dans le cœur du réacteur du vaisseau amiral a failli détruire toute la flotte d’expédition. Heureusement, les techniciens étaient plus que compétents et ont pu éviter le pire. Les réparations ont pris pas mal de temps et ont forcé l’expédition à revenir sans avoir accompli son objectif.',
            '5' => 'Un être vivant composé d’énergie pure est monté à bord et a plongé tous les membres de l’expédition dans une étrange transe, les forçant à fixer les motifs hypnotiques sur les écrans d’ordinateur. Lorsque la plupart d’entre eux ont fini par sortir de cet état, la mission a dû être abandonnée car ils n’avaient plus assez de deutérium.',
            '6' => 'Le nouveau module de navigation est encore instable. Le saut de l’expédition les a non seulement menés dans la mauvaise direction, mais a utilisé tout le carburant deutérium. Heureusement, le saut de la flotte les a ramenés près de la lune de la planète de départ. Un peu déçue, l’expédition revient maintenant sans propulsion impulsionnelle. Le voyage de retour prendra plus de temps que prévu.',
            '7' => 'Votre expédition a découvert l’immensité vide de l’espace. Il n’y avait pas même un petit astéroïde, ni radiation, ni particule qui aurait pu rendre cette expédition intéressante.',
            '8' => 'Eh bien, nous savons maintenant que ces anomalies rouges de classe 5 n’ont pas seulement des effets chaotiques sur les systèmes de navigation des vaisseaux, mais génèrent aussi des hallucinations massives chez l’équipage. L’expédition n’a rien ramené.',
            '9' => 'Votre flotte d’expédition a pris contact avec une race extraterrestre amicale. Ils ont annoncé qu’ils enverraient un représentant avec des marchandises à échanger vers vos mondes.',
            '10' => 'Votre expédition a pris de magnifiques photos d’une super nova. Rien de nouveau n’a pu être obtenu de l’expédition, mais au moins il y a de bonnes chances de gagner le concours de la "Meilleure photo de l’univers" dans le numéro du mois prochain du magazine OGame.',
            '11' => 'Votre flotte d’expédition a suivi des signaux étranges pendant un certain temps. Finalement, ils ont remarqué que ces signaux étaient envoyés par une vieille sonde envoyée il y a des générations pour saluer les espèces étrangères. La sonde a été sauvée et certains musées de votre planète d’origine ont déjà exprimé leur intérêt.',
            '12' => 'Malgré les premiers scans très prometteurs de ce secteur, nous sommes malheureusement revenus bredouilles.',
            '13' => 'À part quelques petits animaux domestiques pittoresques provenant d’une planète marécageuse inconnue, cette expédition ne ramène rien de palpitant.',
            '14' => 'Le vaisseau amiral de l’expédition est entré en collision avec un vaisseau étranger qui a sauté au milieu de la flotte sans aucun avertissement. Le vaisseau étranger a explosé et les dégâts sur le vaisseau amiral sont substantiels. L’expédition ne peut pas continuer dans ces conditions, et la flotte va commencer son retour une fois les réparations nécessaires effectuées.',
            '15' => 'Notre équipe d’expédition est tombée sur une étrange colonie abandonnée il y a des éons. Après l’atterrissage, notre équipage a commencé à souffrir d’une forte fièvre causée par un virus extraterrestre. Il a été établi que ce virus a anéanti toute la civilisation sur cette planète. Notre équipe rentre à la maison pour soigner les membres d’équipage malades. Malheureusement, nous avons dû interrompre la mission et nous rentrons bredouilles.',
            '16' => 'Un étrange virus informatique a attaqué le système de navigation peu après le départ. Cela a forcé la flotte d’expédition à voler en cercles. Inutile de dire que l’expédition n’a pas été vraiment couronnée de succès.',
        ],
    ],

    // Gain Resources
    'expedition_gain_resources' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionGainResources class.
        'body' => [
            '1' => 'Sur un planétoïde isolé, nous avons trouvé des gisements de ressources facilement accessibles et en avons récolté quelques-unes avec succès.',
            '2' => 'Votre expédition a découvert un petit astéroïde sur lequel quelques ressources ont pu être récoltées.',
            '3' => 'Votre expédition a trouvé un ancien convoi de transporteurs, entièrement chargé mais déserté. Une partie des ressources a pu être sauvée.',
            '4' => 'Votre flotte d’expédition signale la découverte d’une épave géante d’un vaisseau extraterrestre. Ils n’ont pas pu apprendre de leurs technologies mais ont réussi à diviser le vaisseau en ses composants principaux et en ont tiré des ressources utiles.',
            '5' => 'Sur une minuscule lune possédant sa propre atmosphère, votre expédition a trouvé d’énormes stocks de ressources brutes. L’équipage au sol tente de soulever et de charger ce trésor naturel.',
            '6' => 'Des ceintures de minéraux autour d’une planète inconnue contenaient d’innombrables ressources. Les vaisseaux d’expédition reviennent et leurs soutes sont pleines !',
        ],
    ],

    // Gain Dark Matter
    'expedition_gain_dark_matter' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionGainDarkMatter class.
        'body' => [
            '1' => 'L’expédition a suivi des signaux étranges jusqu’à un astéroïde. Dans le noyau de l’astéroïde, une petite quantité de matière noire a été trouvée. L’astéroïde a été ramené et les explorateurs tentent d’extraire la matière noire.',
            '2' => 'L’expédition a pu capturer et stocker une certaine quantité de matière noire.',
            '3' => 'Nous avons rencontré un étrange extraterrestre sur le pont d’un petit vaisseau qui nous a donné une boîte de matière noire en échange de quelques calculs mathématiques simples.',
            '4' => 'Nous avons trouvé les restes d’un vaisseau extraterrestre. Nous avons trouvé un petit conteneur avec un peu de matière noire sur une étagère dans la soute !',
            '5' => 'Notre expédition a établi le premier contact avec une race spéciale. Il semble qu’une créature faite d’énergie pure, qui se fait appeler Legorian, ait traversé les vaisseaux de l’expédition et ait décidé d’aider notre espèce sous-développée. Une boîte contenant de la matière noire s’est matérialisée sur le pont du vaisseau !',
            '6' => 'Notre expédition a pris le contrôle d’un vaisseau fantôme qui transportait une petite quantité de matière noire. Nous n’avons trouvé aucun indice sur ce qui est arrivé à l’équipage d’origine, mais nos techniciens ont pu sauver la matière noire.',
            '7' => 'Notre expédition a réalisé une expérience unique. Ils ont pu récolter de la matière noire à partir d’une étoile mourante.',
            '8' => 'Notre expédition a localisé une station spatiale rouillée, qui semblait flotter sans contrôle dans l’espace depuis longtemps. La station elle-même était totalement inutile, cependant, on a découvert que de la matière noire était stockée dans le réacteur. Nos techniciens essaient d’en sauver autant que possible.',
        ],
    ],

    // Gain Ships
    'expedition_gain_ships' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionGainShips class.
        'body' => [
            '1' => 'Notre expédition a trouvé une planète qui a été presque détruite lors d’une certaine série de guerres. Différents vaisseaux flottent en orbite. Les techniciens essaient d’en réparer quelques-uns. Peut-être obtiendrons-nous aussi des informations sur ce qui s’est passé ici.',
            '2' => 'Nous avons trouvé une station de pirates déserte. De vieux vaisseaux traînent dans le hangar. Nos techniciens vérifient si certains d’entre eux sont encore utilisables.',
            '3' => 'Votre expédition est tombée sur les chantiers spatiaux d’une colonie abandonnée il y a des éons. Dans le hangar des chantiers, ils découvrent des vaisseaux qui pourraient être récupérés. Les techniciens tentent de remettre certains d’entre eux en état de vol.',
            '4' => 'Nous sommes tombés sur les restes d’une expédition précédente ! Nos techniciens vont essayer de remettre certains vaisseaux en service.',
            '5' => 'Notre expédition est tombée sur un vieux chantier spatial automatique. Certains vaisseaux sont encore en phase de production et nos techniciens tentent actuellement de réactiver les générateurs d’énergie du chantier.',
            '6' => 'Nous avons trouvé les restes d’une armada. Les techniciens se sont directement rendus sur les vaisseaux presque intacts pour essayer de les faire fonctionner à nouveau.',
            '7' => 'Nous avons trouvé la planète d’une civilisation éteinte. Nous pouvons voir une station spatiale géante intacte en orbite. Certains de vos techniciens et pilotes se sont rendus à la surface à la recherche de vaisseaux encore utilisables.',
        ],
    ],

    // Gain Item
    'expedition_gain_item' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionGainItem class.
        'body' => [
            '1' => 'Une flotte en fuite a laissé un objet derrière elle, afin de nous distraire pour faciliter son évasion.',
        ],
    ],

    // Failed and Speedup
    'expedition_failed_and_speedup' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionSpeedup class.
        'body' => [
            '1' => 'Vos expéditions ne signalent aucune anomalie dans le secteur exploré. Mais la flotte a rencontré des vents solaires lors de son retour. Cela a eu pour résultat d’accélérer le voyage de retour. Votre expédition rentre un peu plus tôt.',
            '2' => 'Le nouveau commandant audacieux a traversé avec succès un trou de ver instable pour raccourcir le vol de retour ! Cependant, l’expédition elle-même n’a rien apporté de nouveau.',
            '3' => 'Un couplage inattendu dans les bobines d’énergie des moteurs a accéléré le retour de l’expédition, elle rentre plus tôt que prévu. Les premiers rapports indiquent qu’ils n’ont rien de palpitant à raconter.',
        ],
    ],

    // Failure and Delay
    'expedition_failed_and_delay' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionDelay class.
        'body' => [
            '1' => 'Votre expédition est entrée dans un secteur rempli de tempêtes de particules. Cela a provoqué une surcharge des réserves d’énergie et la plupart des systèmes principaux des vaisseaux sont tombés en panne. Vos mécaniciens ont pu éviter le pire, mais l’expédition va revenir avec un retard important.',
            '2' => 'Votre navigateur a commis une grave erreur dans ses calculs, ce qui a entraîné un mauvais calcul du saut de l’expédition. Non seulement la flotte a complètement manqué sa cible, mais le voyage de retour prendra beaucoup plus de temps que prévu initialement.',
            '3' => 'Le vent solaire d’une géante rouge a ruiné le saut de l’expédition et il faudra pas mal de temps pour calculer le saut de retour. Il n’y avait rien d’autre que le vide spatial entre les étoiles dans ce secteur. La flotte reviendra plus tard que prévu.',
        ],
    ],

    // Battle
    'expedition_battle' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionBattle class.
        'body' => [
            '1' => 'Des barbares primitifs nous attaquent avec des vaisseaux spatiaux qui ne méritent même pas ce nom. Si les tirs deviennent sérieux, nous serons forcés de riposter.',
            '2' => 'Nous avons dû combattre quelques pirates qui étaient, heureusement, peu nombreux.',
            '3' => 'Nous avons capté des transmissions radio de pirates ivres. Il semble que nous serons bientôt attaqués.',
            '4' => 'Notre expédition a été attaquée par un petit groupe de vaisseaux inconnus !',
            '5' => 'Des pirates de l’espace vraiment désespérés ont tenté de capturer notre flotte d’expédition.',
            '6' => 'Des vaisseaux au look exotique ont attaqué la flotte d’expédition sans avertissement !',
            '7' => 'Votre flotte d’expédition a eu un premier contact inamical avec une espèce inconnue.',
        ],
    ],

    // Loss of Fleet
    'expedition_loss_of_fleet' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionLossOfFleet class.
        'body' => [
            '1' => 'Une fusion du cœur du vaisseau de tête entraîne une réaction en chaîne, qui détruit toute la flotte d’expédition dans une explosion spectaculaire.',
        ],
    ],

    // Merchant Found
    'expedition_merchant_found' => [
        'from' => 'Commandement de la Flotte',
        'subject' => 'Résultat de l’expédition',
        // An expedition message can have different variations which are parsed by the ExpeditionMerchantFound class.
        'body' => [
            '1' => 'Votre flotte d’expédition a pris contact avec une race extraterrestre amicale. Ils ont annoncé qu’ils enverraient un représentant avec des marchandises à échanger vers vos mondes.',
            '2' => 'Un mystérieux vaisseau marchand s’est approché de votre expédition. Le commerçant a proposé de visiter vos planètes et de fournir des services commerciaux spéciaux.',
            '3' => 'L’expédition a rencontré un convoi de marchands intergalactiques. L’un des marchands a accepté de visiter votre monde d’origine pour proposer des opportunités commerciales.',
        ],
    ],

    // ------------------------
    // Buddy Request Received
    'buddy_request_received' => [
        'from' => 'Amis',
        'subject' => 'Demande d’ami',
        'body' => 'Vous avez reçu une nouvelle demande d’ami de la part de :sender_name.<span style="display:none;">:buddy_request_id</span>',
    ],

    // ------------------------
    // Buddy Request Accepted
    'buddy_request_accepted' => [
        'from' => 'Amis',
        'subject' => 'Demande d’ami acceptée',
        'body' => 'Le joueur :accepter_name vous a ajouté à sa liste d’amis.',
    ],

    // ------------------------
    // Buddy Removed
    'buddy_removed' => [
        'from' => 'Amis',
        'subject' => 'Vous avez été supprimé d’une liste d’amis',
        'body' => 'Le joueur :remover_name vous a retiré de sa liste d’amis.',
    ],
];