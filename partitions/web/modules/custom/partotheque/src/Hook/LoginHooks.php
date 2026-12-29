<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\partotheque\Identite;

/**
 * Note d'information RGPD sur la page de connexion.
 */
final class LoginHooks {

  #[Hook('form_user_login_form_alter')]
  public function loginForm(array &$form): void {
    $form['name']['#title'] = 'Identifiant';
    $form['privacy'] = [
      '#type' => 'inline_template',
      '#weight' => 200,
      '#context' => ['contact' => Identite::contact(), 'orchestre' => Identite::orchestre(), 'hebergeur' => Identite::hebergeur()],
      '#cache' => ['tags' => ['config:system.site']],
      '#template' => <<<'TWIG'
<div class="privacy">
  <p>Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.</p>
  <details>
    <summary>Vos données personnelles</summary>
    <p>{{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.</p>
    <p>Pour chaque partition, le site enregistre seulement le nombre total de téléchargements, sans savoir qui les a faits. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.</p>
    <p>Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.</p>
  </details>
</div>
TWIG,
    ];
  }

}
