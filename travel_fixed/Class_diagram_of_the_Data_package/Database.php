<?php
namespace Class_diagram_of_the_Data_package;

use PDO;

/**
 * Opens the SQLite file and creates the tables.
 * @access public
 * @package Class_diagram_of_the_Data_package
 */
class Database {
	/** @AttributeType String */
	private $_path;
	/** The open connection. */
	private $_pdo;

	public function __construct($aPath = null) {
		$this->_path = $aPath ?: __DIR__ . '/../travel.db';
		$this->_pdo = new PDO('sqlite:' . $this->_path);
		$this->_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$this->_pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
		$this->initSchema();
	}

	/** @return String */
	public function getPath() {
		return $this->_path;
	}

	/** @param String aPath */
	public function setPath($aPath) {
		$this->_path = $aPath;
	}

	/** Returns the open PDO connection. */
	public function connect() {
		return $this->_pdo;
	}

	/** Creates the tables if they do not exist and adds sample services. */
	public function initSchema() {
		$this->_pdo->exec(
			'CREATE TABLE IF NOT EXISTS users (
				id INTEGER PRIMARY KEY AUTOINCREMENT,
				full_name TEXT NOT NULL,
				email TEXT NOT NULL UNIQUE,
				password_hash TEXT NOT NULL,
				role TEXT NOT NULL DEFAULT \'customer\'
			)'
		);
		$this->_pdo->exec(
			'CREATE TABLE IF NOT EXISTS services (
				id INTEGER PRIMARY KEY AUTOINCREMENT,
				name TEXT NOT NULL,
				category TEXT NOT NULL,
				destination TEXT NOT NULL,
				price REAL NOT NULL
			)'
		);
		$count = (int) $this->_pdo->query('SELECT COUNT(*) FROM services')->fetchColumn();
		if ($count === 0) {
			$stmt = $this->_pdo->prepare(
				'INSERT INTO services (name, category, destination, price) VALUES (?, ?, ?, ?)'
			);
			$samples = array(
				array('Istanbul City Tour', 'Tour', 'Istanbul', 120.0),
				array('Cairo to Dubai Flight', 'Flight', 'Dubai', 310.0),
				array('Paris Hotel (3 nights)', 'Hotel', 'Paris', 540.0),
				array('Amman Airport Transfer', 'Transfer', 'Amman', 35.0),
				array('Dubai Desert Safari', 'Tour', 'Dubai', 85.0),
				array('Rome Boutique Hotel (2 nights)', 'Hotel', 'Rome', 290.0),
			);
			foreach ($samples as $row) {
				$stmt->execute($row);
			}
		}
	}
}
?>
