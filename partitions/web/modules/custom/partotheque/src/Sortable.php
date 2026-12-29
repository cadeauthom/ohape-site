<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Template\Attribute;

/**
 * Sortable Views tables: headers and values read by js/sort.js.
 */
final class Sortable {

  /**
   * Marks the given columns of a Views table as sortable.
   *
   * @param array $variables
   *   Variables of views_view_table.
   * @param array<string, string> $columns
   *   Field => 'text' or 'number'.
   * @param array<int, array<string, int|string>> $values
   *   Row index => field => sort value, when the cell text is not enough.
   */
  public static function table(array &$variables, array $columns, array $values = []): void {
    foreach ($columns as $field => $type) {
      if (isset($variables['header'][$field]['attributes'])) {
        $variables['header'][$field]['attributes']->setAttribute('data-sort', $type);
      }
    }
    foreach (array_keys($variables['rows']) as $i) {
      foreach ($values[$i] ?? [] as $field => $value) {
        if (!isset($variables['rows'][$i]['columns'][$field])) {
          continue;
        }
        $column = &$variables['rows'][$i]['columns'][$field];
        if (!($column['attributes'] ?? NULL) instanceof Attribute) {
          $column['attributes'] = new Attribute($column['attributes'] ?? []);
        }
        $column['attributes']->setAttribute('data-sort-value', (string) $value);
        unset($column);
      }
    }
    $variables['#attached']['library'][] = 'partotheque/sort';
  }

  /**
   * Adds attributes to a row of a Views table.
   */
  public static function rowAttributes(array &$row, array $attributes): void {
    if (($row['attributes'] ?? NULL) instanceof Attribute) {
      foreach ($attributes as $name => $value) {
        $row['attributes']->setAttribute($name, $value);
      }
      return;
    }
    $row['attributes'] = ($row['attributes'] ?? []) + $attributes;
  }

}
