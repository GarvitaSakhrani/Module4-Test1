<?php

namespace Drupal\blogs_expose\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\node\Entity\Node;

/**
 * Controller for Blog API.
 */
class BlogApiController extends ControllerBase {

  /**
   * Exposes all blog nodes via API.
   */
  public function getAllBlogs(Request $request) {
    $config = $this->config('blogs_expose.settings');

    $query = \Drupal::entityQuery('node')
      ->condition('type', 'blogs')
      ->condition('status', 1)
      ->accessCheck(TRUE);

    if ($config->get('enable_date_range')) {
      $start_date = $request->query->get('start_date');
      $end_date = $request->query->get('end_date');

      if ($start_date) {
        $start_timestamp = strtotime($start_date);
        if ($start_timestamp !== FALSE) {
          $query->condition('created', $start_timestamp, '>=');
        }
      }
      if ($end_date) {
        $end_timestamp = strtotime($end_date);
        if ($end_timestamp !== FALSE) {
          $query->condition('created', $end_timestamp, '<=');
        }
      }
    }

    if ($config->get('enable_author_filter')) {
      $authors = $request->query->get('authors');
      if ($authors) {
        $author_ids = explode(',', $authors);
        $query->condition('uid', $author_ids, 'IN');
      }
    }

    if ($config->get('enable_tag_filter')) {
      $tags = $request->query->get('tags');
      if ($tags) {
        $tag_ids = explode(',', $tags);
        $query->condition('field_tags.target_id', $tag_ids, 'IN');
      }
    }

    $nids = $query->execute();
    $nodes = Node::loadMultiple($nids);

    $data = [];

    foreach ($nodes as $node) {
      $item = [
        'nid' => $node->id(),
        'title' => $node->getTitle(),
        'body' => strip_tags($node->get('body')->value),
        'published_date' => date('Y-m-d', $node->getCreatedTime()),
        'author' => $node->getOwner()->getDisplayName(),
        'tags' => [],
      ];

      if ($node->hasField('field_tags') && !$node->get('field_tags')->isEmpty()) {
        foreach ($node->get('field_tags')->referencedEntities() as $term) {
          $item['tags'][] = $term->getName();
        }
      }

      $data[] = $item;
    }

    return new JsonResponse($data);
  }

}
