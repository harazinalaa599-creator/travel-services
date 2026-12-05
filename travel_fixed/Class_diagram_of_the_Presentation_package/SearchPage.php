<?php
namespace Class_diagram_of_the_Presentation_package;

/**
 * Boundary class: the search form and the result table.
 * @access public
 * @package Class_diagram_of_the_Presentation_package
 */
class SearchPage {
	const CATEGORIES = 'Flight,Hotel,Tour,Transfer';

	/** @AttributeType String */
	private $_keyword;
	/** @AttributeType String */
	private $_category;

	public function getKeyword() { return $this->_keyword; }
	public function setKeyword($aKeyword) { $this->_keyword = $aKeyword; }
	public function getCategory() { return $this->_category; }
	public function setCategory($aCategory) { $this->_category = $aCategory; }

	/** Builds the HTML page: $aServices is the list of TravelService objects found. */
	public static function render($aUser, $aServices, $aKeyword = '', $aCategory = '') {
		$opts = '<option value="">All categories</option>';
		foreach (explode(',', self::CATEGORIES) as $c) {
			$sel = ($c === $aCategory) ? ' selected' : '';
			$opts .= '<option value="' . $c . '"' . $sel . '>' . $c . '</option>';
		}
		if (count($aServices) > 0) {
			$rows = '';
			foreach ($aServices as $s) {
				$rows .= '<tr><td>' . Layout::e($s->getName()) . '</td><td>' . Layout::e($s->getCategory())
					. '</td><td>' . Layout::e($s->getDestination()) . '</td><td>$' . number_format($s->getPrice(), 2) . '</td></tr>';
			}
			$table = '<table><tr><th>Service</th><th>Category</th><th>Destination</th><th>Price</th></tr>' . $rows . '</table>';
		} else {
			$table = '<p>No services found.</p>';
		}
		$body = '<h2>Search travel services</h2>'
			. '<form method="get" action="/services">'
			. '<label>Keyword</label><input name="keyword" value="' . Layout::e($aKeyword) . '">'
			. '<label>Category</label><select name="category">' . $opts . '</select>'
			. '<button type="submit">Search</button></form>' . $table;
		return Layout::render('Services', $body, $aUser);
	}
}
?>
