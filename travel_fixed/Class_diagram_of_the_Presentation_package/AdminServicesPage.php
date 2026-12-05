<?php
namespace Class_diagram_of_the_Presentation_package;

/**
 * Boundary class: admin page. Designed but not implemented in this increment.
 * @access public
 * @package Class_diagram_of_the_Presentation_package
 */
class AdminServicesPage {
	/** @AttributeType String */
	private $_name;
	/** @AttributeType String */
	private $_category;
	/** @AttributeType float */
	private $_price;

	public function getName() { return $this->_name; }
	public function setName($aName) { $this->_name = $aName; }
	public function getCategory() { return $this->_category; }
	public function setCategory($aCategory) { $this->_category = $aCategory; }
	public function getPrice() { return $this->_price; }
	public function setPrice($aPrice) { $this->_price = $aPrice; }

	public function render() {
		// Not yet implemented (Manage Services use case)
	}
}
?>
