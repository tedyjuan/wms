<?php
defined('BASEPATH') or exit('No direct script access allowed');
class M_master extends CI_Model
{

	function isDuplicate($code, $name, $code_singkatan)
	{
		return $this->db->where('szId', $code);
				$this->db->or_where('szName', $name);
				$this->db->or_where('szAbbreviation', $code_singkatan);
				$this->db->get('wms_sm_branch');
				$this->db->row();

	}
	function grid_counter($uuid = null)
	{
		$this->db->select('
						a.*, 
						b.szName AS nameBranch');
		$this->db->from('wms_sm_counter a');
		$this->db->join('wms_sm_branch b', 'b.szId = a.szBranchId', 'inner');
		if ($uuid != null) {
			$this->db->where('a.iId', $uuid);
		}
		$this->db->order_by('a.iId', 'DESC');
		return $this->db->get();
	}
	function grid_zona($uuid = null)
	{
		$this->db->select('
						a.*, 
						b.szName AS nameWarhouse,
						c.szName AS nameBranch');
		$this->db->from('wms_inv_zone a');
		$this->db->join('wms_inv_warehouse b', 'b.szId = a.szWarehouseId', 'inner');
		$this->db->join('wms_sm_branch c', 'c.szId = a.szBranchId', 'inner');
		if ($uuid != null) {
			$this->db->where('a.iId', $uuid);
		}
		$this->db->order_by('a.iId', 'DESC');
		return $this->db->get();
	}
	function grid_Rak($uuid = null)
	{

		$this->db->select('a.*,
						 b.szName AS branchName,
						  c.szName AS warehouseName,
						   d.szName AS zoneName');
		$this->db->from('wms_sm_rack a');
		$this->db->join('wms_sm_branch b', 'b.szId = a.szBranchId', 'inner');
		$this->db->join('wms_inv_warehouse c', 'c.szId = a.szWarehouseId', 'inner');
		$this->db->join('wms_inv_zone d', 'd.szId = a.szZoneId', 'inner');
		if ($uuid != null) {
			$this->db->where('a.iId', $uuid);
		}
		$this->db->order_by('a.iInternalId', 'DESC');
		return $this->db->get();

	}
	function grid_slot($uuid = null)
	{
		return [];

	}
}
