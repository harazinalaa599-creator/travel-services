<?php
namespace Class_diagram_of_the_Logic_package;

use Class_diagram_of_the_Data_package\Database;

/**
 * Control class: bookings. Designed but not implemented in this increment.
 * @access public
 * @package Class_diagram_of_the_Logic_package
 */
class BookingController {
	/** @AttributeType Database */
	private $_db;

	public function __construct(Database $aDb) {
		$this->_db = $aDb;
	}

	public function getDb() { return $this->_db; }
	public function setDb(Database $aDb) { $this->_db = $aDb; }

	public function createBooking() {
		// Not yet implemented (Book Service use case)
	}

	public function cancelBooking() {
		// Not yet implemented (Book Service use case)
	}

	public function listBookings() {
		// Not yet implemented (Book Service use case)
	}
}
?>
