<?php
namespace Class_diagram_of_the_Presentation_package;

/**
 * Boundary class: booking form. Designed but not implemented in this increment.
 * @access public
 * @package Class_diagram_of_the_Presentation_package
 */
class BookingPage {
	/** @AttributeType int */
	private $_serviceId;
	/** @AttributeType String (date, format YYYY-MM-DD) */
	private $_travelDate;

	public function getServiceId() { return $this->_serviceId; }
	public function setServiceId($aServiceId) { $this->_serviceId = $aServiceId; }
	public function getTravelDate() { return $this->_travelDate; }
	public function setTravelDate($aTravelDate) { $this->_travelDate = $aTravelDate; }

	public function render() {
		// Not yet implemented (Book Service use case)
	}
}
?>
