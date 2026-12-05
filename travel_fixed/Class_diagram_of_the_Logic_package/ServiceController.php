<?php
namespace Class_diagram_of_the_Logic_package;

use Class_diagram_of_the_Data_package\Database;
use Class_diagram_of_the_Data_package\TravelService;

/**
 * Control class: searches the travel services.
 * @access public
 * @package Class_diagram_of_the_Logic_package
 */
class ServiceController {
	/** @AttributeType Database */
	private $_db;

	public function __construct(Database $aDb) {
		$this->_db = $aDb;
	}

	public function getDb() { return $this->_db; }
	public function setDb(Database $aDb) { $this->_db = $aDb; }

	/** Returns the services that match the keyword and the category. */
	public function search($aKeyword = '', $aCategory = '') {
		return TravelService::find($this->_db, trim($aKeyword), trim($aCategory));
	}

	public function addService() {
		// Not yet implemented (Manage Services use case)
	}

	public function updateService() {
		// Not yet implemented (Manage Services use case)
	}

	public function deleteService() {
		// Not yet implemented (Manage Services use case)
	}
}
?>
