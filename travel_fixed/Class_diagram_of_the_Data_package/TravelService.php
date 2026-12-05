<?php
namespace Class_diagram_of_the_Data_package;

/**
 * Entity class: one service in the catalog (flight, hotel, tour, transfer).
 * @access public
 * @package Class_diagram_of_the_Data_package
 */
class TravelService {
	/** @AttributeType int */
	private $_id;
	/** @AttributeType String */
	private $_name;
	/** @AttributeType String */
	private $_category;
	/** @AttributeType String */
	private $_destination;
	/** @AttributeType float */
	private $_price;

	public function __construct($aId = null, $aName = '', $aCategory = '', $aDestination = '', $aPrice = 0.0) {
		$this->_id = $aId;
		$this->_name = $aName;
		$this->_category = $aCategory;
		$this->_destination = $aDestination;
		$this->_price = $aPrice;
	}

	public function getId() { return $this->_id; }
	public function setId($aId) { $this->_id = $aId; }
	public function getName() { return $this->_name; }
	public function setName($aName) { $this->_name = $aName; }
	public function getCategory() { return $this->_category; }
	public function setCategory($aCategory) { $this->_category = $aCategory; }
	public function getDestination() { return $this->_destination; }
	public function setDestination($aDestination) { $this->_destination = $aDestination; }
	public function getPrice() { return $this->_price; }
	public function setPrice($aPrice) { $this->_price = $aPrice; }

	/** Returns the services whose name or destination matches the keyword and whose category matches. */
	public static function find(Database $aDb, $aKeyword = '', $aCategory = '') {
		$sql = 'SELECT * FROM services WHERE 1=1';
		$params = array();
		if ($aKeyword !== '') {
			$sql .= ' AND (name LIKE ? OR destination LIKE ?)';
			$params[] = '%' . $aKeyword . '%';
			$params[] = '%' . $aKeyword . '%';
		}
		if ($aCategory !== '') {
			$sql .= ' AND category = ?';
			$params[] = $aCategory;
		}
		$sql .= ' ORDER BY name';
		$stmt = $aDb->connect()->prepare($sql);
		$stmt->execute($params);
		$result = array();
		foreach ($stmt->fetchAll() as $r) {
			$result[] = new TravelService($r['id'], $r['name'], $r['category'], $r['destination'], (float) $r['price']);
		}
		return $result;
	}
}
?>
