<?php
namespace Class_diagram_of_the_Data_package;

/**
 * Entity class: one reservation. Designed but not implemented in this increment.
 * @access public
 * @package Class_diagram_of_the_Data_package
 */
class Booking {
	/** @AttributeType int */
	private $_id;
	/** @AttributeType int */
	private $_userId;
	/** @AttributeType int */
	private $_serviceId;
	/** @AttributeType String (date, format YYYY-MM-DD) */
	private $_travelDate;

	public function getId() { return $this->_id; }
	public function setId($aId) { $this->_id = $aId; }
	public function getUserId() { return $this->_userId; }
	public function setUserId($aUserId) { $this->_userId = $aUserId; }
	public function getServiceId() { return $this->_serviceId; }
	public function setServiceId($aServiceId) { $this->_serviceId = $aServiceId; }
	public function getTravelDate() { return $this->_travelDate; }
	public function setTravelDate($aTravelDate) { $this->_travelDate = $aTravelDate; }

	public function create() {
		// Not yet implemented (Book Service use case)
	}

	public function cancel() {
		// Not yet implemented (Book Service use case)
	}
}
?>
