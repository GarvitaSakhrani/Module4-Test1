<?php

namespace Drupal\blogs_expose\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Settings form for Exposing Blogs.
 */
class BlogApiSettingsForm extends ConfigFormBase {

  /**
   * Function used to return Form Id.
   *
   * @return string
   *   The form ID.
   */
  public function getFormId() {
    return 'blogs_expose_settings_form';
  }

  /**
   * Function  to return config.
   */
  protected function getEditableConfigNames() {
    return ['blogs_expose.settings'];
  }

  /**
   * Function containing form fields.
   *
   * @param array Form
   *   The Form array
   * @param \Drupal\Core\Form\FormStateInterface object
   *   The current state of Form
   *
   * @return array
   *   The form structure.
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('blogs_expose.settings');

    $form['enable_date_range'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Enable Date Range Filter'),
      '#default_value' => $config->get('enable_date_range'),
      '#description' => $this->t('Allow filtering blogs by start_date and end_date query parameters.'),
    ];

    $form['enable_author_filter'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Enable Author Filter'),
      '#default_value' => $config->get('enable_author_filter'),
      '#description' => $this->t('Allow filtering blogs by authors (comma separated user IDs).'),
    ];

    $form['enable_tag_filter'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Enable Tag Filter'),
      '#default_value' => $config->get('enable_tag_filter'),
      '#description' => $this->t('Allow filtering blogs by tags (comma separated taxonomy term IDs).'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * Function to submit configurations.
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('blogs_expose.settings')
      ->set('enable_date_range', $form_state->getValue('enable_date_range'))
      ->set('enable_author_filter', $form_state->getValue('enable_author_filter'))
      ->set('enable_tag_filter', $form_state->getValue('enable_tag_filter'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
