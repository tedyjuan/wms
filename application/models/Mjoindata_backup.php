<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Mjoindata extends CI_Model
{

	function grid_rak($uuid = null)
	{
		$this->db->select('a.*, b.name AS nm_gudang, c.name AS nm_zona');
		$this->db->from('racks a');
		$this->db->join('warehouses b', 'b.code = a.warehouse_code', 'inner');
		$this->db->join('zones c', 'c.code = a.zone_code', 'inner');
		if($uuid != null){
			$this->db->where('a.uuid', $uuid);
		}
		$this->db->order_by('a.id', 'DESC');
		return $this->db->get();

	}
	function grid_slot($uuid = null)
	{
		$this->db->select('a.*, 
						b.warehouse_code,
						b.zone_code,
						b.name AS nm_rak,
						c.name AS nm_gudang,
						d.name AS nm_zona');
		$this->db->from('slot a');
		$this->db->join('racks b', 'b.code = a.rack_code', 'inner');
		$this->db->join('warehouses c', 'c.code = b.warehouse_code', 'inner');
		$this->db->join('zones d', 'd.code = b.zone_code', 'inner');
		if($uuid != null){
			$this->db->where('a.uuid', $uuid);
		}
		$this->db->order_by('a.id', 'DESC');
		return $this->db->get();

	}
	function grid_rak_select($cari)
	{

		$query =  $this->db->query("SELECT a.*, 
								b.name AS nm_gudang, 
								c.name AS nm_zona
							FROM racks AS a 
							INNER JOIN warehouses b ON b.code = a.warehouse_code
							INNER JOIN zones c ON c.code = a.zone_code
							WHERE (a.`code` LIKE '%$cari%' OR a.`name` LIKE '%$cari%')
        ");
		return $query->result_array();

	}

	
	function grid_produk($uuid = null) {
		$this->db->select('a.*, 
						b.name AS nm_uom, 
						c.name AS nm_kategori');
		$this->db->from('products AS a ');
		$this->db->join('uoms b', 'b.code = a.uom_code', 'inner');
		$this->db->join('categories c', 'c.code = a.categorie_code', 'inner');
		if($uuid != null){
			$this->db->where('a.uuid', $uuid);
		}
		return $this->db->get();
	}


}
