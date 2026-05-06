<?php

return [
    // Error messages
    'error' => [
        'cannot_send_to_self' => 'Vous ne pouvez pas vous envoyer une demande d’ami à vous-même.',
        'user_not_found' => 'Utilisateur introuvable.',
        'cannot_send_to_admin' => 'Impossible d’envoyer des demandes d’ami aux administrateurs.',
        'cannot_send_to_user' => 'Impossible d’envoyer une demande d’ami à cet utilisateur.',
        'already_buddies' => 'Vous êtes déjà ami avec cet utilisateur.',
        'request_exists' => 'Une demande d’ami existe déjà entre ces utilisateurs.',
        'request_not_found' => 'Demande d’ami introuvable.',
        'not_authorized_accept' => 'Vous n’êtes pas autorisé à accepter cette demande.',
        'not_authorized_reject' => 'Vous n’êtes pas autorisé à rejeter cette demande.',
        'not_authorized_cancel' => 'Vous n’êtes pas autorisé à annuler cette demande.',
        'already_processed' => 'Cette demande a déjà été traitée.',
        'relationship_not_found' => 'Relation d’amitié introuvable.',
        'cannot_ignore_self' => 'Vous ne pouvez pas vous ignorer vous-même.',
        'already_ignored' => 'Ce joueur est déjà ignoré.',
        'not_in_ignore_list' => 'Ce joueur n’est pas dans votre liste d’ignorés.',
        'send_request_failed' => 'Échec de l’envoi de la demande d’ami.',
        'ignore_player_failed' => 'Échec de l’action ignorer le joueur.',
        'delete_buddy_failed' => 'Échec de la suppression de l’ami.',
        'search_too_short' => 'Trop peu de caractères ! Veuillez en saisir au moins 2.',
        'invalid_action' => 'Action invalide.',
    ],

    // Success messages
    'success' => [
        'request_sent' => 'Demande d’ami envoyée avec succès !',
        'request_cancelled' => 'Demande d’ami annulée avec succès.',
        'request_accepted' => 'Demande d’ami acceptée !',
        'request_rejected' => 'Demande d’ami rejetée.',
        'request_accepted_symbol' => '✓ Demande d’ami acceptée',
        'request_rejected_symbol' => '✗ Demande d’ami rejetée',
        'buddy_deleted' => 'Ami supprimé avec succès !',
        'player_ignored' => 'Joueur ignoré avec succès !',
        'player_unignored' => 'Le joueur n’est plus ignoré.',
    ],

    // UI labels and titles
    'ui' => [
        'page_title' => 'Amis',
        'my_buddies' => 'Mes amis',
        'ignored_players' => 'Joueurs ignorés',
        'buddy_request' => 'demande d’ami',
        'buddy_request_title' => 'Demande d’ami',
        'buddy_request_to' => 'Demande d’ami pour',
        'buddy_requests' => 'Demandes d’ami',
        'new_buddy_request' => 'Nouvelle demande d’ami',
        'write_message' => 'Écrire un message',
        'send_message' => 'Envoyer un message',
        'send' => 'envoyer',
        'search_placeholder' => 'Rechercher...',
        'no_buddies_found' => 'Aucun ami trouvé',
        'no_buddy_requests' => 'Vous n’avez aucune demande d’ami pour le moment.',
        'no_requests_sent' => 'Vous n’avez envoyé aucune demande d’ami.',
        'no_ignored_players' => 'Aucun joueur ignoré',
        'requests_received' => 'demandes reçues',
        'requests_sent' => 'demandes envoyées',
        'new' => 'nouveau',
        'new_label' => 'Nouveau',
        'from' => 'De :',
        'to' => 'À :',
        'online' => 'en ligne',
        'received_request_from' => 'Vous avez reçu une nouvelle demande d’ami de la part de',
    ],

    // Actions
    'action' => [
        'accept_request' => 'Accepter la demande d’ami',
        'reject_request' => 'Rejeter la demande d’ami',
        'withdraw_request' => 'Retirer la demande d’ami',
        'delete_buddy' => 'Supprimer l’ami',
        'confirm_delete_buddy' => 'Voulez-vous vraiment supprimer votre ami',
        'add_as_buddy' => 'Ajouter comme ami',
        'ignore_player' => 'Êtes-vous sûr de vouloir ignorer',
        'remove_from_ignore' => 'Retirer de la liste d’ignorés',
        'report_message' => 'Signaler ce message à un opérateur de jeu ?',
    ],

    // Table headers
    'table' => [
        'id' => 'ID',
        'name' => 'Nom',
        'points' => 'Points',
        'rank' => 'Rang',
        'alliance' => 'Alliance',
        'coords' => 'Coordonnées',
        'actions' => 'Actions',
    ],

    // Common
    'common' => [
        'yes' => 'oui',
        'no' => 'Non',
        'caution' => 'Attention',
    ],
];