<?php

// Global variable for table object
$evento = NULL;

//
// Table class for evento
//
class cevento {
	var $TableVar = 'evento';
	var $TableName = 'evento';
	var $TableType = 'TABLE';
	var $eve_cod;
	var $eve_evt_cod;
	var $eve_dep_cod;
	var $eve_prv_cod;
	var $eve_mun_cod;
	var $eve_com_cod;
	var $eve_lug;
	var $eve_nom;
	var $eve_des;
	var $eve_obj;
	var $eve_res;
	var $eve_dur;
	var $eve_fei;
	var $eve_fef;
	var $eve_dis;
	var $eve_com;
	var $eve_hom;
	var $eve_muj;
	var $eve_for;
	var $eve_dem;
	var $eve_sta;
	var $eve_lo1;
	var $eve_tx1;
	var $eve_tit;
	var $eve_tx2;
	var $eve_ftx;
	var $eve_fi1_a;
	var $eve_fi1_b;
	var $eve_fi1_c;
	var $eve_fi2_a;
	var $eve_fi2_b;
	var $eve_fi2_c;
	var $eve_fi3_a;
	var $eve_fi3_b;
	var $eve_fi3_c;
	var $eve_fi1;
	var $eve_fi2;
	var $eve_fi3;
	var $fields = array();
	var $UseTokenInUrl = EW_USE_TOKEN_IN_URL;
	var $Export; // Export
	var $ExportOriginalValue = EW_EXPORT_ORIGINAL_VALUE;
	var $ExportAll = TRUE;
	var $SendEmail; // Send email
	var $TableCustomInnerHtml; // Custom inner HTML
	var $BasicSearchKeyword; // Basic search keyword
	var $BasicSearchType; // Basic search type
	var $CurrentFilter; // Current filter
	var $CurrentOrder; // Current order
	var $CurrentOrderType; // Current order type
	var $RowType; // Row type
	var $CssClass; // CSS class
	var $CssStyle; // CSS style
	var $RowAttrs = array(); // Row custom attributes
	var $TableFilter = "";
	var $CurrentAction; // Current action
	var $UpdateConflict; // Update conflict
	var $EventName; // Event name
	var $EventCancelled; // Event cancelled
	var $CancelMessage; // Cancel message

	//
	// Table class constructor
	//
	function cevento() {
		global $Language;

		// eve_cod
		$this->eve_cod = new cField('evento', 'evento', 'x_eve_cod', 'eve_cod', '`eve_cod`', 19, -1, FALSE, '`eve_cod`', FALSE);
		$this->eve_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['eve_cod'] =& $this->eve_cod;

		// eve_evt_cod
		$this->eve_evt_cod = new cField('evento', 'evento', 'x_eve_evt_cod', 'eve_evt_cod', '`eve_evt_cod`', 19, -1, FALSE, '`eve_evt_cod`', FALSE);
		$this->eve_evt_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['eve_evt_cod'] =& $this->eve_evt_cod;

		// eve_dep_cod
		$this->eve_dep_cod = new cField('evento', 'evento', 'x_eve_dep_cod', 'eve_dep_cod', '`eve_dep_cod`', 18, -1, FALSE, '`eve_dep_cod`', FALSE);
		$this->eve_dep_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['eve_dep_cod'] =& $this->eve_dep_cod;

		// eve_prv_cod
		$this->eve_prv_cod = new cField('evento', 'evento', 'x_eve_prv_cod', 'eve_prv_cod', '`eve_prv_cod`', 200, -1, FALSE, '`eve_prv_cod`', FALSE);
		$this->fields['eve_prv_cod'] =& $this->eve_prv_cod;

		// eve_mun_cod
		$this->eve_mun_cod = new cField('evento', 'evento', 'x_eve_mun_cod', 'eve_mun_cod', '`eve_mun_cod`', 200, -1, FALSE, '`eve_mun_cod`', FALSE);
		$this->fields['eve_mun_cod'] =& $this->eve_mun_cod;

		// eve_com_cod
		$this->eve_com_cod = new cField('evento', 'evento', 'x_eve_com_cod', 'eve_com_cod', '`eve_com_cod`', 200, -1, FALSE, '`eve_com_cod`', FALSE);
		$this->fields['eve_com_cod'] =& $this->eve_com_cod;

		// eve_lug
		$this->eve_lug = new cField('evento', 'evento', 'x_eve_lug', 'eve_lug', '`eve_lug`', 200, -1, FALSE, '`eve_lug`', FALSE);
		$this->fields['eve_lug'] =& $this->eve_lug;

		// eve_nom
		$this->eve_nom = new cField('evento', 'evento', 'x_eve_nom', 'eve_nom', '`eve_nom`', 200, -1, FALSE, '`eve_nom`', FALSE);
		$this->fields['eve_nom'] =& $this->eve_nom;

		// eve_des
		$this->eve_des = new cField('evento', 'evento', 'x_eve_des', 'eve_des', '`eve_des`', 200, -1, FALSE, '`eve_des`', FALSE);
		$this->fields['eve_des'] =& $this->eve_des;

		// eve_obj
		$this->eve_obj = new cField('evento', 'evento', 'x_eve_obj', 'eve_obj', '`eve_obj`', 200, -1, FALSE, '`eve_obj`', FALSE);
		$this->fields['eve_obj'] =& $this->eve_obj;

		// eve_res
		$this->eve_res = new cField('evento', 'evento', 'x_eve_res', 'eve_res', '`eve_res`', 200, -1, FALSE, '`eve_res`', FALSE);
		$this->fields['eve_res'] =& $this->eve_res;

		// eve_dur
		$this->eve_dur = new cField('evento', 'evento', 'x_eve_dur', 'eve_dur', '`eve_dur`', 131, -1, FALSE, '`eve_dur`', FALSE);
		$this->eve_dur->FldDefaultErrMsg = $Language->Phrase("IncorrectFloat");
		$this->fields['eve_dur'] =& $this->eve_dur;

		// eve_fei
		$this->eve_fei = new cField('evento', 'evento', 'x_eve_fei', 'eve_fei', '`eve_fei`', 133, 7, FALSE, '`eve_fei`', FALSE);
		$this->eve_fei->FldDefaultErrMsg = str_replace("%s", "/", $Language->Phrase("IncorrectDateDMY"));
		$this->fields['eve_fei'] =& $this->eve_fei;

		// eve_fef
		$this->eve_fef = new cField('evento', 'evento', 'x_eve_fef', 'eve_fef', '`eve_fef`', 133, 7, FALSE, '`eve_fef`', FALSE);
		$this->eve_fef->FldDefaultErrMsg = str_replace("%s", "/", $Language->Phrase("IncorrectDateDMY"));
		$this->fields['eve_fef'] =& $this->eve_fef;

		// eve_dis
		$this->eve_dis = new cField('evento', 'evento', 'x_eve_dis', 'eve_dis', '`eve_dis`', 200, -1, FALSE, '`eve_dis`', FALSE);
		$this->fields['eve_dis'] =& $this->eve_dis;

		// eve_com
		$this->eve_com = new cField('evento', 'evento', 'x_eve_com', 'eve_com', '`eve_com`', 201, -1, FALSE, '`eve_com`', FALSE);
		$this->fields['eve_com'] =& $this->eve_com;

		// eve_hom
		$this->eve_hom = new cField('evento', 'evento', 'x_eve_hom', 'eve_hom', '`eve_hom`', 19, -1, FALSE, '`eve_hom`', FALSE);
		$this->eve_hom->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['eve_hom'] =& $this->eve_hom;

		// eve_muj
		$this->eve_muj = new cField('evento', 'evento', 'x_eve_muj', 'eve_muj', '`eve_muj`', 19, -1, FALSE, '`eve_muj`', FALSE);
		$this->eve_muj->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['eve_muj'] =& $this->eve_muj;

		// eve_for
		$this->eve_for = new cField('evento', 'evento', 'x_eve_for', 'eve_for', '`eve_for`', 200, -1, FALSE, '`eve_for`', FALSE);
		$this->fields['eve_for'] =& $this->eve_for;

		// eve_dem
		$this->eve_dem = new cField('evento', 'evento', 'x_eve_dem', 'eve_dem', '`eve_dem`', 17, -1, FALSE, '`eve_dem`', FALSE);
		$this->eve_dem->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['eve_dem'] =& $this->eve_dem;

		// eve_sta
		$this->eve_sta = new cField('evento', 'evento', 'x_eve_sta', 'eve_sta', '`eve_sta`', 16, -1, FALSE, '`eve_sta`', FALSE);
		$this->eve_sta->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['eve_sta'] =& $this->eve_sta;

		// eve_lo1
		$this->eve_lo1 = new cField('evento', 'evento', 'x_eve_lo1', 'eve_lo1', '`eve_lo1`', 200, -1, TRUE, '`eve_lo1`', FALSE);
		$this->eve_lo1->UploadPath = "../cargadas/";
		$this->fields['eve_lo1'] =& $this->eve_lo1;

		// eve_tx1
		$this->eve_tx1 = new cField('evento', 'evento', 'x_eve_tx1', 'eve_tx1', '`eve_tx1`', 200, -1, FALSE, '`eve_tx1`', FALSE);
		$this->fields['eve_tx1'] =& $this->eve_tx1;

		// eve_tit
		$this->eve_tit = new cField('evento', 'evento', 'x_eve_tit', 'eve_tit', '`eve_tit`', 200, -1, FALSE, '`eve_tit`', FALSE);
		$this->fields['eve_tit'] =& $this->eve_tit;

		// eve_tx2
		$this->eve_tx2 = new cField('evento', 'evento', 'x_eve_tx2', 'eve_tx2', '`eve_tx2`', 200, -1, FALSE, '`eve_tx2`', FALSE);
		$this->fields['eve_tx2'] =& $this->eve_tx2;

		// eve_ftx
		$this->eve_ftx = new cField('evento', 'evento', 'x_eve_ftx', 'eve_ftx', '`eve_ftx`', 200, -1, FALSE, '`eve_ftx`', FALSE);
		$this->fields['eve_ftx'] =& $this->eve_ftx;

		// eve_fi1_a
		$this->eve_fi1_a = new cField('evento', 'evento', 'x_eve_fi1_a', 'eve_fi1_a', '`eve_fi1_a`', 200, -1, FALSE, '`eve_fi1_a`', FALSE);
		$this->fields['eve_fi1_a'] =& $this->eve_fi1_a;

		// eve_fi1_b
		$this->eve_fi1_b = new cField('evento', 'evento', 'x_eve_fi1_b', 'eve_fi1_b', '`eve_fi1_b`', 200, -1, FALSE, '`eve_fi1_b`', FALSE);
		$this->fields['eve_fi1_b'] =& $this->eve_fi1_b;

		// eve_fi1_c
		$this->eve_fi1_c = new cField('evento', 'evento', 'x_eve_fi1_c', 'eve_fi1_c', '`eve_fi1_c`', 200, -1, FALSE, '`eve_fi1_c`', FALSE);
		$this->fields['eve_fi1_c'] =& $this->eve_fi1_c;

		// eve_fi2_a
		$this->eve_fi2_a = new cField('evento', 'evento', 'x_eve_fi2_a', 'eve_fi2_a', '`eve_fi2_a`', 200, -1, FALSE, '`eve_fi2_a`', FALSE);
		$this->fields['eve_fi2_a'] =& $this->eve_fi2_a;

		// eve_fi2_b
		$this->eve_fi2_b = new cField('evento', 'evento', 'x_eve_fi2_b', 'eve_fi2_b', '`eve_fi2_b`', 200, -1, FALSE, '`eve_fi2_b`', FALSE);
		$this->fields['eve_fi2_b'] =& $this->eve_fi2_b;

		// eve_fi2_c
		$this->eve_fi2_c = new cField('evento', 'evento', 'x_eve_fi2_c', 'eve_fi2_c', '`eve_fi2_c`', 200, -1, FALSE, '`eve_fi2_c`', FALSE);
		$this->fields['eve_fi2_c'] =& $this->eve_fi2_c;

		// eve_fi3_a
		$this->eve_fi3_a = new cField('evento', 'evento', 'x_eve_fi3_a', 'eve_fi3_a', '`eve_fi3_a`', 200, -1, FALSE, '`eve_fi3_a`', FALSE);
		$this->fields['eve_fi3_a'] =& $this->eve_fi3_a;

		// eve_fi3_b
		$this->eve_fi3_b = new cField('evento', 'evento', 'x_eve_fi3_b', 'eve_fi3_b', '`eve_fi3_b`', 200, -1, FALSE, '`eve_fi3_b`', FALSE);
		$this->fields['eve_fi3_b'] =& $this->eve_fi3_b;

		// eve_fi3_c
		$this->eve_fi3_c = new cField('evento', 'evento', 'x_eve_fi3_c', 'eve_fi3_c', '`eve_fi3_c`', 200, -1, FALSE, '`eve_fi3_c`', FALSE);
		$this->fields['eve_fi3_c'] =& $this->eve_fi3_c;

		// eve_fi1
		$this->eve_fi1 = new cField('evento', 'evento', 'x_eve_fi1', 'eve_fi1', '`eve_fi1`', 200, -1, TRUE, '`eve_fi1`', FALSE);
		$this->eve_fi1->UploadPath = "../cargadas/";
		$this->fields['eve_fi1'] =& $this->eve_fi1;

		// eve_fi2
		$this->eve_fi2 = new cField('evento', 'evento', 'x_eve_fi2', 'eve_fi2', '`eve_fi2`', 200, -1, TRUE, '`eve_fi2`', FALSE);
		$this->eve_fi2->UploadPath = "../cargadas/";
		$this->fields['eve_fi2'] =& $this->eve_fi2;

		// eve_fi3
		$this->eve_fi3 = new cField('evento', 'evento', 'x_eve_fi3', 'eve_fi3', '`eve_fi3`', 200, -1, TRUE, '`eve_fi3`', FALSE);
		$this->eve_fi3->UploadPath = "../cargadas/";
		$this->fields['eve_fi3'] =& $this->eve_fi3;
	}

	// Table caption
	function TableCaption() {
		global $Language;
		return $Language->TablePhrase($this->TableVar, "TblCaption");
	}

	// Page caption
	function PageCaption($Page) {
		global $Language;
		$Caption = $Language->TablePhrase($this->TableVar, "TblPageCaption" . $Page);
		if ($Caption == "") $Caption = "Page " . $Page;
		return $Caption;
	}

	// Export return page
	function ExportReturnUrl() {
		$url = @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_EXPORT_RETURN_URL];
		return ($url <> "") ? $url : ew_CurrentPage();
	}

	function setExportReturnUrl($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_EXPORT_RETURN_URL] = $v;
	}

	// Records per page
	function getRecordsPerPage() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_REC_PER_PAGE];
	}

	function setRecordsPerPage($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_REC_PER_PAGE] = $v;
	}

	// Start record number
	function getStartRecordNumber() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_START_REC];
	}

	function setStartRecordNumber($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_START_REC] = $v;
	}

	// Search highlight name
	function HighlightName() {
		return "evento_Highlight";
	}

	// Advanced search
	function getAdvancedSearch($fld) {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_ADVANCED_SEARCH . "_" . $fld];
	}

	function setAdvancedSearch($fld, $v) {
		if (@$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_ADVANCED_SEARCH . "_" . $fld] <> $v) {
			$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_ADVANCED_SEARCH . "_" . $fld] = $v;
		}
	}

	// Basic search keyword
	function getSessionBasicSearchKeyword() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_BASIC_SEARCH];
	}

	function setSessionBasicSearchKeyword($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_BASIC_SEARCH] = $v;
	}

	// Basic search type
	function getSessionBasicSearchType() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_BASIC_SEARCH_TYPE];
	}

	function setSessionBasicSearchType($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_BASIC_SEARCH_TYPE] = $v;
	}

	// Search WHERE clause
	function getSearchWhere() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_SEARCH_WHERE];
	}

	function setSearchWhere($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_SEARCH_WHERE] = $v;
	}

	// Single column sort
	function UpdateSort(&$ofld) {
		if ($this->CurrentOrder == $ofld->FldName) {
			$sSortField = $ofld->FldExpression;
			$sLastSort = $ofld->getSort();
			if ($this->CurrentOrderType == "ASC" || $this->CurrentOrderType == "DESC") {
				$sThisSort = $this->CurrentOrderType;
			} else {
				$sThisSort = ($sLastSort == "ASC") ? "DESC" : "ASC";
			}
			$ofld->setSort($sThisSort);
			$this->setSessionOrderBy($sSortField . " " . $sThisSort); // Save to Session
		} else {
			$ofld->setSort("");
		}
	}

	// Session WHERE clause
	function getSessionWhere() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_WHERE];
	}

	function setSessionWhere($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_WHERE] = $v;
	}

	// Session ORDER BY
	function getSessionOrderBy() {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_ORDER_BY];
	}

	function setSessionOrderBy($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_ORDER_BY] = $v;
	}

	// Session key
	function getKey($fld) {
		return @$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_KEY . "_" . $fld];
	}

	function setKey($fld, $v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_KEY . "_" . $fld] = $v;
	}

	// Table level SQL
	function SqlFrom() { // From
		return "`evento`";
	}

	function SqlSelect() { // Select
		return "SELECT * FROM " . $this->SqlFrom();
	}

	function SqlWhere() { // Where
		$sWhere = "";
		$this->TableFilter = "";
		if ($this->TableFilter <> "") {
			if ($sWhere <> "") $sWhere .= "(" . $sWhere . ") AND (";
			$sWhere .= "(" . $this->TableFilter . ")";
		}
		return $sWhere;
	}

	function SqlGroupBy() { // Group By
		return "";
	}

	function SqlHaving() { // Having
		return "";
	}

	function SqlOrderBy() { // Order By
		return "";
	}

	// Check if Anonymous User is allowed
	function AllowAnonymousUser() {
		switch (EW_PAGE_ID) {
			case "add":
			case "register":
			case "addopt":
				return ;
			case "edit":
			case "update":
				return ;
			case "delete":
				return ;
			case "view":
				return ;
			case "search":
				return ;
			default:
				return ;
		}
	}

	// Apply User ID filters
	function ApplyUserIDFilters($sFilter) {
		return $sFilter;
	}

	// Get SQL
	function GetSQL($where, $orderby) {
		return ew_BuildSelectSql($this->SqlSelect(), $this->SqlWhere(),
			$this->SqlGroupBy(), $this->SqlHaving(), $this->SqlOrderBy(),
			$where, $orderby);
	}

	// Table SQL
	function SQL() {
		$sFilter = $this->CurrentFilter;
		$sFilter = $this->ApplyUserIDFilters($sFilter);
		$sSort = $this->getSessionOrderBy();
		return ew_BuildSelectSql($this->SqlSelect(), $this->SqlWhere(),
			$this->SqlGroupBy(), $this->SqlHaving(), $this->SqlOrderBy(),
			$sFilter, $sSort);
	}

	// Table SQL with List page filter
	function SelectSQL() {
		$sFilter = $this->getSessionWhere();
		if ($this->CurrentFilter <> "") {
			if ($sFilter <> "") $sFilter = "(" . $sFilter . ") AND ";
			$sFilter .= "(" . $this->CurrentFilter . ")";
		}
		$sFilter = $this->ApplyUserIDFilters($sFilter);
		$sSort = $this->getSessionOrderBy();
		return ew_BuildSelectSql($this->SqlSelect(), $this->SqlWhere(), $this->SqlGroupBy(),
			$this->SqlHaving(), $this->SqlOrderBy(), $sFilter, $sSort);
	}

	// Try to get record count
	function TryGetRecordCount($sSql) {
		global $conn;
		$cnt = -1;
		if ($this->TableType == 'TABLE' || $this->TableType == 'VIEW') {
			$sSql = "SELECT COUNT(*) FROM" . substr($sSql, 13);
		} else {
			$sSql = "SELECT COUNT(*) FROM (" . $sSql . ") EW_COUNT_TABLE";
		}
		if ($rs = $conn->Execute($sSql)) {
			if (!$rs->EOF && $rs->FieldCount() > 0) {
				$cnt = $rs->fields[0];
				$rs->Close();
			}
		}
		return intval($cnt);
	}

	// Get record count based on filter (for detail record count in master table pages)
	function LoadRecordCount($sFilter) {
		$origFilter = $this->CurrentFilter;
		$this->CurrentFilter = $sFilter;
		$this->Recordset_Selecting($this->CurrentFilter);
		$sSql = $this->SQL();
		$cnt = $this->TryGetRecordCount($sSql);
		if ($cnt == -1) {
			if ($rs = $this->LoadRs($this->CurrentFilter)) {
				$cnt = $rs->RecordCount();
				$rs->Close();
			}
		}
		$this->CurrentFilter = $origFilter;
		return intval($cnt);
	}

	// Get record count (for current List page)
	function SelectRecordCount() {
		global $conn;
		$origFilter = $this->CurrentFilter;
		$this->Recordset_Selecting($this->CurrentFilter);
		$sSql = $this->SelectSQL();
		$cnt = $this->TryGetRecordCount($sSql);
		if ($cnt == -1) {
			if ($rs = $conn->Execute($this->SelectSQL())) {
				$cnt = $rs->RecordCount();
				$rs->Close();
			}
		}
		$this->CurrentFilter = $origFilter;
		return intval($cnt);
	}

	// INSERT statement
	function InsertSQL(&$rs) {
		global $conn;
		$names = "";
		$values = "";
		foreach ($rs as $name => $value) {
			$names .= $this->fields[$name]->FldExpression . ",";
			$values .= ew_QuotedValue($value, $this->fields[$name]->FldDataType) . ",";
		}
		if (substr($names, -1) == ",") $names = substr($names, 0, strlen($names)-1);
		if (substr($values, -1) == ",") $values = substr($values, 0, strlen($values)-1);
		return "INSERT INTO `evento` ($names) VALUES ($values)";
	}

	// UPDATE statement
	function UpdateSQL(&$rs) {
		global $conn;
		$SQL = "UPDATE `evento` SET ";
		foreach ($rs as $name => $value) {
			$SQL .= $this->fields[$name]->FldExpression . "=";
			$SQL .= ew_QuotedValue($value, $this->fields[$name]->FldDataType) . ",";
		}
		if (substr($SQL, -1) == ",") $SQL = substr($SQL, 0, strlen($SQL)-1);
		if ($this->CurrentFilter <> "")	$SQL .= " WHERE " . $this->CurrentFilter;
		return $SQL;
	}

	// DELETE statement
	function DeleteSQL(&$rs) {
		$SQL = "DELETE FROM `evento` WHERE ";
		$SQL .= ew_QuotedName('eve_cod') . '=' . ew_QuotedValue($rs['eve_cod'], $this->eve_cod->FldDataType) . ' AND ';
		if (substr($SQL, -5) == " AND ") $SQL = substr($SQL, 0, strlen($SQL)-5);
		if ($this->CurrentFilter <> "")	$SQL .= " AND " . $this->CurrentFilter;
		return $SQL;
	}

	// Key filter WHERE clause
	function SqlKeyFilter() {
		return "`eve_cod` = @eve_cod@";
	}

	// Key filter
	function KeyFilter() {
		$sKeyFilter = $this->SqlKeyFilter();
		if (!is_numeric($this->eve_cod->CurrentValue))
			$sKeyFilter = "0=1"; // Invalid key
		$sKeyFilter = str_replace("@eve_cod@", ew_AdjustSql($this->eve_cod->CurrentValue), $sKeyFilter); // Replace key value
		return $sKeyFilter;
	}

	// Return page URL
	function getReturnUrl() {
		$name = EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL;

		// Get referer URL automatically
		if (ew_ServerVar("HTTP_REFERER") <> "" && ew_ReferPage() <> ew_CurrentPage() && ew_ReferPage() <> "login.php") // Referer not same page or login page
			$_SESSION[$name] = ew_ServerVar("HTTP_REFERER"); // Save to Session
		if (@$_SESSION[$name] <> "") {
			return $_SESSION[$name];
		} else {
			return "eventolist.php";
		}
	}

	function setReturnUrl($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL] = $v;
	}

	// List URL
	function ListUrl() {
		return "eventolist.php";
	}

	// View URL
	function ViewUrl() {
		return $this->KeyUrl("eventoview.php", $this->UrlParm());
	}

	// Add URL
	function AddUrl() {
		$AddUrl = "eventoadd.php";
		$sUrlParm = $this->UrlParm();
		if ($sUrlParm <> "")
			$AddUrl .= "?" . $sUrlParm;
		return $AddUrl;
	}

	// Edit URL
	function EditUrl() {
		return $this->KeyUrl("eventoedit.php", $this->UrlParm());
	}

	// Inline edit URL
	function InlineEditUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=edit"));
	}

	// Copy URL
	function CopyUrl() {
		return $this->KeyUrl("eventoadd.php", $this->UrlParm());
	}

	// Inline copy URL
	function InlineCopyUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=copy"));
	}

	// Delete URL
	function DeleteUrl() {
		return $this->KeyUrl("eventodelete.php", $this->UrlParm());
	}

	// Add key value to URL
	function KeyUrl($url, $parm = "") {
		$sUrl = $url . "?";
		if ($parm <> "") $sUrl .= $parm . "&";
		if (!is_null($this->eve_cod->CurrentValue)) {
			$sUrl .= "eve_cod=" . urlencode($this->eve_cod->CurrentValue);
		} else {
			return "javascript:alert(ewLanguage.Phrase(\"InvalidRecord\"));";
		}
		return $sUrl;
	}

	// Sort URL
	function SortUrl(&$fld) {
		if ($this->CurrentAction <> "" || $this->Export <> "" ||
			in_array($fld->FldType, array(128, 204, 205))) { // Unsortable data type
				return "";
		} elseif ($fld->Sortable) {
			$sUrlParm = $this->UrlParm("order=" . urlencode($fld->FldName) . "&ordertype=" . $fld->ReverseSort());
			return ew_CurrentPage() . "?" . $sUrlParm;
		} else {
			return "";
		}
	}

	// Add URL parameter
	function UrlParm($parm = "") {
		$UrlParm = ($this->UseTokenInUrl) ? "t=evento" : "";
		if ($parm <> "") {
			if ($UrlParm <> "")
				$UrlParm .= "&";
			$UrlParm .= $parm;
		}
		return $UrlParm;
	}

	// Load rows based on filter
	function &LoadRs($sFilter) {
		global $conn;

		// Set up filter (SQL WHERE clause) and get return SQL
		$this->CurrentFilter = $sFilter;
		$sSql = $this->SQL();
		return $conn->Execute($sSql);
	}

	// Load row values from recordset
	function LoadListRowValues(&$rs) {
		$this->eve_cod->setDbValue($rs->fields('eve_cod'));
		$this->eve_evt_cod->setDbValue($rs->fields('eve_evt_cod'));
		$this->eve_dep_cod->setDbValue($rs->fields('eve_dep_cod'));
		$this->eve_prv_cod->setDbValue($rs->fields('eve_prv_cod'));
		$this->eve_mun_cod->setDbValue($rs->fields('eve_mun_cod'));
		$this->eve_com_cod->setDbValue($rs->fields('eve_com_cod'));
		$this->eve_lug->setDbValue($rs->fields('eve_lug'));
		$this->eve_nom->setDbValue($rs->fields('eve_nom'));
		$this->eve_des->setDbValue($rs->fields('eve_des'));
		$this->eve_obj->setDbValue($rs->fields('eve_obj'));
		$this->eve_res->setDbValue($rs->fields('eve_res'));
		$this->eve_dur->setDbValue($rs->fields('eve_dur'));
		$this->eve_fei->setDbValue($rs->fields('eve_fei'));
		$this->eve_fef->setDbValue($rs->fields('eve_fef'));
		$this->eve_dis->setDbValue($rs->fields('eve_dis'));
		$this->eve_com->setDbValue($rs->fields('eve_com'));
		$this->eve_hom->setDbValue($rs->fields('eve_hom'));
		$this->eve_muj->setDbValue($rs->fields('eve_muj'));
		$this->eve_for->setDbValue($rs->fields('eve_for'));
		$this->eve_dem->setDbValue($rs->fields('eve_dem'));
		$this->eve_sta->setDbValue($rs->fields('eve_sta'));
		$this->eve_lo1->Upload->DbValue = $rs->fields('eve_lo1');
		$this->eve_tx1->setDbValue($rs->fields('eve_tx1'));
		$this->eve_tit->setDbValue($rs->fields('eve_tit'));
		$this->eve_tx2->setDbValue($rs->fields('eve_tx2'));
		$this->eve_ftx->setDbValue($rs->fields('eve_ftx'));
		$this->eve_fi1_a->setDbValue($rs->fields('eve_fi1_a'));
		$this->eve_fi1_b->setDbValue($rs->fields('eve_fi1_b'));
		$this->eve_fi1_c->setDbValue($rs->fields('eve_fi1_c'));
		$this->eve_fi2_a->setDbValue($rs->fields('eve_fi2_a'));
		$this->eve_fi2_b->setDbValue($rs->fields('eve_fi2_b'));
		$this->eve_fi2_c->setDbValue($rs->fields('eve_fi2_c'));
		$this->eve_fi3_a->setDbValue($rs->fields('eve_fi3_a'));
		$this->eve_fi3_b->setDbValue($rs->fields('eve_fi3_b'));
		$this->eve_fi3_c->setDbValue($rs->fields('eve_fi3_c'));
		$this->eve_fi1->Upload->DbValue = $rs->fields('eve_fi1');
		$this->eve_fi2->Upload->DbValue = $rs->fields('eve_fi2');
		$this->eve_fi3->Upload->DbValue = $rs->fields('eve_fi3');
	}

	// Render list row values
	function RenderListRow() {
		global $conn, $Security;

		// Call Row Rendering event
		$this->Row_Rendering();

   // Common render codes
		// eve_nom

		$this->eve_nom->CellCssStyle = ""; $this->eve_nom->CellCssClass = "";
		$this->eve_nom->CellAttrs = array(); $this->eve_nom->ViewAttrs = array(); $this->eve_nom->EditAttrs = array();

		// eve_lo1
		$this->eve_lo1->CellCssStyle = ""; $this->eve_lo1->CellCssClass = "";
		$this->eve_lo1->CellAttrs = array(); $this->eve_lo1->ViewAttrs = array(); $this->eve_lo1->EditAttrs = array();

		// eve_tx1
		$this->eve_tx1->CellCssStyle = ""; $this->eve_tx1->CellCssClass = "";
		$this->eve_tx1->CellAttrs = array(); $this->eve_tx1->ViewAttrs = array(); $this->eve_tx1->EditAttrs = array();

		// eve_tit
		$this->eve_tit->CellCssStyle = ""; $this->eve_tit->CellCssClass = "";
		$this->eve_tit->CellAttrs = array(); $this->eve_tit->ViewAttrs = array(); $this->eve_tit->EditAttrs = array();

		// eve_tx2
		$this->eve_tx2->CellCssStyle = "width: 200px;"; $this->eve_tx2->CellCssClass = "";
		$this->eve_tx2->CellAttrs = array(); $this->eve_tx2->ViewAttrs = array(); $this->eve_tx2->EditAttrs = array();

		// eve_ftx
		$this->eve_ftx->CellCssStyle = ""; $this->eve_ftx->CellCssClass = "";
		$this->eve_ftx->CellAttrs = array(); $this->eve_ftx->ViewAttrs = array(); $this->eve_ftx->EditAttrs = array();

		// eve_fi1_a
		$this->eve_fi1_a->CellCssStyle = ""; $this->eve_fi1_a->CellCssClass = "";
		$this->eve_fi1_a->CellAttrs = array(); $this->eve_fi1_a->ViewAttrs = array(); $this->eve_fi1_a->EditAttrs = array();

		// eve_fi1_b
		$this->eve_fi1_b->CellCssStyle = ""; $this->eve_fi1_b->CellCssClass = "";
		$this->eve_fi1_b->CellAttrs = array(); $this->eve_fi1_b->ViewAttrs = array(); $this->eve_fi1_b->EditAttrs = array();

		// eve_fi1_c
		$this->eve_fi1_c->CellCssStyle = ""; $this->eve_fi1_c->CellCssClass = "";
		$this->eve_fi1_c->CellAttrs = array(); $this->eve_fi1_c->ViewAttrs = array(); $this->eve_fi1_c->EditAttrs = array();

		// eve_fi2_a
		$this->eve_fi2_a->CellCssStyle = ""; $this->eve_fi2_a->CellCssClass = "";
		$this->eve_fi2_a->CellAttrs = array(); $this->eve_fi2_a->ViewAttrs = array(); $this->eve_fi2_a->EditAttrs = array();

		// eve_fi2_b
		$this->eve_fi2_b->CellCssStyle = ""; $this->eve_fi2_b->CellCssClass = "";
		$this->eve_fi2_b->CellAttrs = array(); $this->eve_fi2_b->ViewAttrs = array(); $this->eve_fi2_b->EditAttrs = array();

		// eve_fi2_c
		$this->eve_fi2_c->CellCssStyle = ""; $this->eve_fi2_c->CellCssClass = "";
		$this->eve_fi2_c->CellAttrs = array(); $this->eve_fi2_c->ViewAttrs = array(); $this->eve_fi2_c->EditAttrs = array();

		// eve_fi3_a
		$this->eve_fi3_a->CellCssStyle = ""; $this->eve_fi3_a->CellCssClass = "";
		$this->eve_fi3_a->CellAttrs = array(); $this->eve_fi3_a->ViewAttrs = array(); $this->eve_fi3_a->EditAttrs = array();

		// eve_fi3_b
		$this->eve_fi3_b->CellCssStyle = ""; $this->eve_fi3_b->CellCssClass = "";
		$this->eve_fi3_b->CellAttrs = array(); $this->eve_fi3_b->ViewAttrs = array(); $this->eve_fi3_b->EditAttrs = array();

		// eve_fi3_c
		$this->eve_fi3_c->CellCssStyle = ""; $this->eve_fi3_c->CellCssClass = "";
		$this->eve_fi3_c->CellAttrs = array(); $this->eve_fi3_c->ViewAttrs = array(); $this->eve_fi3_c->EditAttrs = array();

		// eve_fi1
		$this->eve_fi1->CellCssStyle = ""; $this->eve_fi1->CellCssClass = "";
		$this->eve_fi1->CellAttrs = array(); $this->eve_fi1->ViewAttrs = array(); $this->eve_fi1->EditAttrs = array();

		// eve_fi2
		$this->eve_fi2->CellCssStyle = ""; $this->eve_fi2->CellCssClass = "";
		$this->eve_fi2->CellAttrs = array(); $this->eve_fi2->ViewAttrs = array(); $this->eve_fi2->EditAttrs = array();

		// eve_fi3
		$this->eve_fi3->CellCssStyle = ""; $this->eve_fi3->CellCssClass = "";
		$this->eve_fi3->CellAttrs = array(); $this->eve_fi3->ViewAttrs = array(); $this->eve_fi3->EditAttrs = array();

		// eve_nom
		$this->eve_nom->ViewValue = $this->eve_nom->CurrentValue;
		$this->eve_nom->CssStyle = "";
		$this->eve_nom->CssClass = "";
		$this->eve_nom->ViewCustomAttributes = "";

		// eve_lo1
		if (!ew_Empty($this->eve_lo1->Upload->DbValue)) {
			$this->eve_lo1->ViewValue = $this->eve_lo1->Upload->DbValue;
			$this->eve_lo1->ImageWidth = 120;
			$this->eve_lo1->ImageHeight = 0;
			$this->eve_lo1->ImageAlt = $this->eve_lo1->FldAlt();
		} else {
			$this->eve_lo1->ViewValue = "";
		}
		$this->eve_lo1->CssStyle = "";
		$this->eve_lo1->CssClass = "";
		$this->eve_lo1->ViewCustomAttributes = "";

		// eve_tx1
		$this->eve_tx1->ViewValue = $this->eve_tx1->CurrentValue;
		$this->eve_tx1->CssStyle = "";
		$this->eve_tx1->CssClass = "";
		$this->eve_tx1->ViewCustomAttributes = "";

		// eve_tit
		$this->eve_tit->ViewValue = $this->eve_tit->CurrentValue;
		$this->eve_tit->CssStyle = "";
		$this->eve_tit->CssClass = "";
		$this->eve_tit->ViewCustomAttributes = "";

		// eve_tx2
		$this->eve_tx2->ViewValue = $this->eve_tx2->CurrentValue;
		$this->eve_tx2->CssStyle = "";
		$this->eve_tx2->CssClass = "";
		$this->eve_tx2->ViewCustomAttributes = "";

		// eve_ftx
		$this->eve_ftx->ViewValue = $this->eve_ftx->CurrentValue;
		$this->eve_ftx->CssStyle = "";
		$this->eve_ftx->CssClass = "";
		$this->eve_ftx->ViewCustomAttributes = "";

		// eve_fi1_a
		$this->eve_fi1_a->ViewValue = $this->eve_fi1_a->CurrentValue;
		$this->eve_fi1_a->CssStyle = "";
		$this->eve_fi1_a->CssClass = "";
		$this->eve_fi1_a->ViewCustomAttributes = "";

		// eve_fi1_b
		$this->eve_fi1_b->ViewValue = $this->eve_fi1_b->CurrentValue;
		$this->eve_fi1_b->CssStyle = "";
		$this->eve_fi1_b->CssClass = "";
		$this->eve_fi1_b->ViewCustomAttributes = "";

		// eve_fi1_c
		$this->eve_fi1_c->ViewValue = $this->eve_fi1_c->CurrentValue;
		$this->eve_fi1_c->CssStyle = "";
		$this->eve_fi1_c->CssClass = "";
		$this->eve_fi1_c->ViewCustomAttributes = "";

		// eve_fi2_a
		$this->eve_fi2_a->ViewValue = $this->eve_fi2_a->CurrentValue;
		$this->eve_fi2_a->CssStyle = "";
		$this->eve_fi2_a->CssClass = "";
		$this->eve_fi2_a->ViewCustomAttributes = "";

		// eve_fi2_b
		$this->eve_fi2_b->ViewValue = $this->eve_fi2_b->CurrentValue;
		$this->eve_fi2_b->CssStyle = "";
		$this->eve_fi2_b->CssClass = "";
		$this->eve_fi2_b->ViewCustomAttributes = "";

		// eve_fi2_c
		$this->eve_fi2_c->ViewValue = $this->eve_fi2_c->CurrentValue;
		$this->eve_fi2_c->CssStyle = "";
		$this->eve_fi2_c->CssClass = "";
		$this->eve_fi2_c->ViewCustomAttributes = "";

		// eve_fi3_a
		$this->eve_fi3_a->ViewValue = $this->eve_fi3_a->CurrentValue;
		$this->eve_fi3_a->CssStyle = "";
		$this->eve_fi3_a->CssClass = "";
		$this->eve_fi3_a->ViewCustomAttributes = "";

		// eve_fi3_b
		$this->eve_fi3_b->ViewValue = $this->eve_fi3_b->CurrentValue;
		$this->eve_fi3_b->CssStyle = "";
		$this->eve_fi3_b->CssClass = "";
		$this->eve_fi3_b->ViewCustomAttributes = "";

		// eve_fi3_c
		$this->eve_fi3_c->ViewValue = $this->eve_fi3_c->CurrentValue;
		$this->eve_fi3_c->CssStyle = "";
		$this->eve_fi3_c->CssClass = "";
		$this->eve_fi3_c->ViewCustomAttributes = "";

		// eve_fi1
		if (!ew_Empty($this->eve_fi1->Upload->DbValue)) {
			$this->eve_fi1->ViewValue = $this->eve_fi1->Upload->DbValue;
			$this->eve_fi1->ImageWidth = 120;
			$this->eve_fi1->ImageHeight = 0;
			$this->eve_fi1->ImageAlt = $this->eve_fi1->FldAlt();
		} else {
			$this->eve_fi1->ViewValue = "";
		}
		$this->eve_fi1->CssStyle = "";
		$this->eve_fi1->CssClass = "";
		$this->eve_fi1->ViewCustomAttributes = "";

		// eve_fi2
		if (!ew_Empty($this->eve_fi2->Upload->DbValue)) {
			$this->eve_fi2->ViewValue = $this->eve_fi2->Upload->DbValue;
			$this->eve_fi2->ImageWidth = 120;
			$this->eve_fi2->ImageHeight = 0;
			$this->eve_fi2->ImageAlt = $this->eve_fi2->FldAlt();
		} else {
			$this->eve_fi2->ViewValue = "";
		}
		$this->eve_fi2->CssStyle = "";
		$this->eve_fi2->CssClass = "";
		$this->eve_fi2->ViewCustomAttributes = "";

		// eve_fi3
		if (!ew_Empty($this->eve_fi3->Upload->DbValue)) {
			$this->eve_fi3->ViewValue = $this->eve_fi3->Upload->DbValue;
			$this->eve_fi3->ImageWidth = 120;
			$this->eve_fi3->ImageHeight = 0;
			$this->eve_fi3->ImageAlt = $this->eve_fi3->FldAlt();
		} else {
			$this->eve_fi3->ViewValue = "";
		}
		$this->eve_fi3->CssStyle = "";
		$this->eve_fi3->CssClass = "";
		$this->eve_fi3->ViewCustomAttributes = "";

		// eve_nom
		$this->eve_nom->HrefValue = "";
		$this->eve_nom->TooltipValue = "";

		// eve_lo1
		$this->eve_lo1->HrefValue = "";
		$this->eve_lo1->TooltipValue = "";

		// eve_tx1
		$this->eve_tx1->HrefValue = "";
		$this->eve_tx1->TooltipValue = "";

		// eve_tit
		$this->eve_tit->HrefValue = "";
		$this->eve_tit->TooltipValue = "";

		// eve_tx2
		$this->eve_tx2->HrefValue = "";
		$this->eve_tx2->TooltipValue = "";

		// eve_ftx
		$this->eve_ftx->HrefValue = "";
		$this->eve_ftx->TooltipValue = "";

		// eve_fi1_a
		$this->eve_fi1_a->HrefValue = "";
		$this->eve_fi1_a->TooltipValue = "";

		// eve_fi1_b
		$this->eve_fi1_b->HrefValue = "";
		$this->eve_fi1_b->TooltipValue = "";

		// eve_fi1_c
		$this->eve_fi1_c->HrefValue = "";
		$this->eve_fi1_c->TooltipValue = "";

		// eve_fi2_a
		$this->eve_fi2_a->HrefValue = "";
		$this->eve_fi2_a->TooltipValue = "";

		// eve_fi2_b
		$this->eve_fi2_b->HrefValue = "";
		$this->eve_fi2_b->TooltipValue = "";

		// eve_fi2_c
		$this->eve_fi2_c->HrefValue = "";
		$this->eve_fi2_c->TooltipValue = "";

		// eve_fi3_a
		$this->eve_fi3_a->HrefValue = "";
		$this->eve_fi3_a->TooltipValue = "";

		// eve_fi3_b
		$this->eve_fi3_b->HrefValue = "";
		$this->eve_fi3_b->TooltipValue = "";

		// eve_fi3_c
		$this->eve_fi3_c->HrefValue = "";
		$this->eve_fi3_c->TooltipValue = "";

		// eve_fi1
		$this->eve_fi1->HrefValue = "";
		$this->eve_fi1->TooltipValue = "";

		// eve_fi2
		$this->eve_fi2->HrefValue = "";
		$this->eve_fi2->TooltipValue = "";

		// eve_fi3
		$this->eve_fi3->HrefValue = "";
		$this->eve_fi3->TooltipValue = "";

		// Call Row Rendered event
		$this->Row_Rendered();
	}

	// Aggregate list row values
	function AggregateListRowValues() {
	}

	// Aggregate list row (for rendering)
	function AggregateListRow() {
	}

	// Row styles
	function RowStyles() {
		$sAtt = "";
		$sStyle = trim($this->CssStyle);
		if (@$this->RowAttrs["style"] <> "")
			$sStyle .= " " . $this->RowAttrs["style"];
		$sClass = trim($this->CssClass);
		if (@$this->RowAttrs["class"] <> "")
			$sClass .= " " . $this->RowAttrs["class"];
		if (trim($sStyle) <> "")
			$sAtt .= " style=\"" . trim($sStyle) . "\"";
		if (trim($sClass) <> "")
			$sAtt .= " class=\"" . trim($sClass) . "\"";
		return $sAtt;
	}

	// Row attributes
	function RowAttributes() {
		$sAtt = $this->RowStyles();
		if ($this->Export == "") {
			foreach ($this->RowAttrs as $k => $v) {
				if ($k <> "class" && $k <> "style" && trim($v) <> "")
					$sAtt .= " " . $k . "=\"" . trim($v) . "\"";
			}
		}
		return $sAtt;
	}

	// Field object by name
	function fields($fldname) {
		return $this->fields[$fldname];
	}

	// Table level events
	// Recordset Selecting event
	function Recordset_Selecting(&$filter) {

		// Enter your code here	
	}

	// Recordset Selected event
	function Recordset_Selected(&$rs) {

		//echo "Recordset Selected";
	}

	// Recordset Search Validated event
	function Recordset_SearchValidated() {

		// Example:
		//global $MyTable;
		//$MyTable->MyField1->AdvancedSearch->SearchValue = "your search criteria"; // Search value

	}

	// Recordset Searching event
	function Recordset_Searching(&$filter) {

		// Enter your code here	
	}

	// Row_Selecting event
	function Row_Selecting(&$filter) {

		// Enter your code here	
	}

	// Row Selected event
	function Row_Selected(&$rs) {

		//echo "Row Selected";
	}

	// Row Rendering event
	function Row_Rendering() {

		// Enter your code here	
	}

	// Row Rendered event
	function Row_Rendered() {

		// To view properties of field class, use:
		//var_dump($this-><FieldName>); 

	}

	// Row Inserting event
	function Row_Inserting(&$rs) {

		// Enter your code here
		// To cancel, set return value to FALSE

		return TRUE;
	}

	// Row Inserted event
	function Row_Inserted(&$rs) {

		//echo "Row Inserted"
	}

	// Row Updating event
	function Row_Updating(&$rsold, &$rsnew) {

		// Enter your code here
		// To cancel, set return value to FALSE

		return TRUE;
	}

	// Row Updated event
	function Row_Updated(&$rsold, &$rsnew) {

		//echo "Row Updated";
	}

	// Row Update Conflict event
	function Row_UpdateConflict(&$rsold, &$rsnew) {

		// Enter your code here
		// To ignore conflict, set return value to FALSE

		return TRUE;
	}

	// Row Deleting event
	function Row_Deleting(&$rs) {

		// Enter your code here
		// To cancel, set return value to False

		return TRUE;
	}

	// Row Deleted event
	function Row_Deleted(&$rs) {

		//echo "Row Deleted";
	}

	// Email Sending event
	function Email_Sending(&$Email, &$Args) {

		//var_dump($Email); var_dump($Args); exit();
		return TRUE;
	}
}
?>
