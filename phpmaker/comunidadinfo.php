<?php

// Global variable for table object
$comunidad = NULL;

//
// Table class for comunidad
//
class ccomunidad {
	var $TableVar = 'comunidad';
	var $TableName = 'comunidad';
	var $TableType = 'TABLE';
	var $com_dep_cod;
	var $com_prv_cod;
	var $com_mun_cod;
	var $com_cor;
	var $com_cod;
	var $com_nom;
	var $com_clo;
	var $com_pob;
	var $com_hom;
	var $com_muj;
	var $com_viv;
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
	function ccomunidad() {
		global $Language;

		// com_dep_cod
		$this->com_dep_cod = new cField('comunidad', 'comunidad', 'x_com_dep_cod', 'com_dep_cod', '`com_dep_cod`', 18, -1, FALSE, '`com_dep_cod`', FALSE);
		$this->com_dep_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['com_dep_cod'] =& $this->com_dep_cod;

		// com_prv_cod
		$this->com_prv_cod = new cField('comunidad', 'comunidad', 'x_com_prv_cod', 'com_prv_cod', '`com_prv_cod`', 200, -1, FALSE, '`com_prv_cod`', FALSE);
		$this->fields['com_prv_cod'] =& $this->com_prv_cod;

		// com_mun_cod
		$this->com_mun_cod = new cField('comunidad', 'comunidad', 'x_com_mun_cod', 'com_mun_cod', '`com_mun_cod`', 200, -1, FALSE, '`com_mun_cod`', FALSE);
		$this->fields['com_mun_cod'] =& $this->com_mun_cod;

		// com_cor
		$this->com_cor = new cField('comunidad', 'comunidad', 'x_com_cor', 'com_cor', '`com_cor`', 200, -1, FALSE, '`com_cor`', FALSE);
		$this->fields['com_cor'] =& $this->com_cor;

		// com_cod
		$this->com_cod = new cField('comunidad', 'comunidad', 'x_com_cod', 'com_cod', '`com_cod`', 200, -1, FALSE, '`com_cod`', FALSE);
		$this->fields['com_cod'] =& $this->com_cod;

		// com_nom
		$this->com_nom = new cField('comunidad', 'comunidad', 'x_com_nom', 'com_nom', '`com_nom`', 200, -1, FALSE, '`com_nom`', FALSE);
		$this->fields['com_nom'] =& $this->com_nom;

		// com_clo
		$this->com_clo = new cField('comunidad', 'comunidad', 'x_com_clo', 'com_clo', '`com_clo`', 200, -1, FALSE, '`com_clo`', FALSE);
		$this->fields['com_clo'] =& $this->com_clo;

		// com_pob
		$this->com_pob = new cField('comunidad', 'comunidad', 'x_com_pob', 'com_pob', '`com_pob`', 19, -1, FALSE, '`com_pob`', FALSE);
		$this->com_pob->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['com_pob'] =& $this->com_pob;

		// com_hom
		$this->com_hom = new cField('comunidad', 'comunidad', 'x_com_hom', 'com_hom', '`com_hom`', 3, -1, FALSE, '`com_hom`', FALSE);
		$this->com_hom->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['com_hom'] =& $this->com_hom;

		// com_muj
		$this->com_muj = new cField('comunidad', 'comunidad', 'x_com_muj', 'com_muj', '`com_muj`', 3, -1, FALSE, '`com_muj`', FALSE);
		$this->com_muj->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['com_muj'] =& $this->com_muj;

		// com_viv
		$this->com_viv = new cField('comunidad', 'comunidad', 'x_com_viv', 'com_viv', '`com_viv`', 3, -1, FALSE, '`com_viv`', FALSE);
		$this->com_viv->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['com_viv'] =& $this->com_viv;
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
		return "comunidad_Highlight";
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
		return "`comunidad`";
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
		return "INSERT INTO `comunidad` ($names) VALUES ($values)";
	}

	// UPDATE statement
	function UpdateSQL(&$rs) {
		global $conn;
		$SQL = "UPDATE `comunidad` SET ";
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
		$SQL = "DELETE FROM `comunidad` WHERE ";
		$SQL .= ew_QuotedName('com_dep_cod') . '=' . ew_QuotedValue($rs['com_dep_cod'], $this->com_dep_cod->FldDataType) . ' AND ';
		$SQL .= ew_QuotedName('com_prv_cod') . '=' . ew_QuotedValue($rs['com_prv_cod'], $this->com_prv_cod->FldDataType) . ' AND ';
		$SQL .= ew_QuotedName('com_mun_cod') . '=' . ew_QuotedValue($rs['com_mun_cod'], $this->com_mun_cod->FldDataType) . ' AND ';
		$SQL .= ew_QuotedName('com_cod') . '=' . ew_QuotedValue($rs['com_cod'], $this->com_cod->FldDataType) . ' AND ';
		if (substr($SQL, -5) == " AND ") $SQL = substr($SQL, 0, strlen($SQL)-5);
		if ($this->CurrentFilter <> "")	$SQL .= " AND " . $this->CurrentFilter;
		return $SQL;
	}

	// Key filter WHERE clause
	function SqlKeyFilter() {
		return "`com_dep_cod` = @com_dep_cod@ AND `com_prv_cod` = '@com_prv_cod@' AND `com_mun_cod` = '@com_mun_cod@' AND `com_cod` = '@com_cod@'";
	}

	// Key filter
	function KeyFilter() {
		$sKeyFilter = $this->SqlKeyFilter();
		if (!is_numeric($this->com_dep_cod->CurrentValue))
			$sKeyFilter = "0=1"; // Invalid key
		$sKeyFilter = str_replace("@com_dep_cod@", ew_AdjustSql($this->com_dep_cod->CurrentValue), $sKeyFilter); // Replace key value
		$sKeyFilter = str_replace("@com_prv_cod@", ew_AdjustSql($this->com_prv_cod->CurrentValue), $sKeyFilter); // Replace key value
		$sKeyFilter = str_replace("@com_mun_cod@", ew_AdjustSql($this->com_mun_cod->CurrentValue), $sKeyFilter); // Replace key value
		$sKeyFilter = str_replace("@com_cod@", ew_AdjustSql($this->com_cod->CurrentValue), $sKeyFilter); // Replace key value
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
			return "comunidadlist.php";
		}
	}

	function setReturnUrl($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL] = $v;
	}

	// List URL
	function ListUrl() {
		return "comunidadlist.php";
	}

	// View URL
	function ViewUrl() {
		return $this->KeyUrl("comunidadview.php", $this->UrlParm());
	}

	// Add URL
	function AddUrl() {
		$AddUrl = "comunidadadd.php";
		$sUrlParm = $this->UrlParm();
		if ($sUrlParm <> "")
			$AddUrl .= "?" . $sUrlParm;
		return $AddUrl;
	}

	// Edit URL
	function EditUrl() {
		return $this->KeyUrl("comunidadedit.php", $this->UrlParm());
	}

	// Inline edit URL
	function InlineEditUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=edit"));
	}

	// Copy URL
	function CopyUrl() {
		return $this->KeyUrl("comunidadadd.php", $this->UrlParm());
	}

	// Inline copy URL
	function InlineCopyUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=copy"));
	}

	// Delete URL
	function DeleteUrl() {
		return $this->KeyUrl("comunidaddelete.php", $this->UrlParm());
	}

	// Add key value to URL
	function KeyUrl($url, $parm = "") {
		$sUrl = $url . "?";
		if ($parm <> "") $sUrl .= $parm . "&";
		if (!is_null($this->com_dep_cod->CurrentValue)) {
			$sUrl .= "com_dep_cod=" . urlencode($this->com_dep_cod->CurrentValue);
		} else {
			return "javascript:alert(ewLanguage.Phrase(\"InvalidRecord\"));";
		}
		if (!is_null($this->com_prv_cod->CurrentValue)) {
			$sUrl .= "&com_prv_cod=" . urlencode($this->com_prv_cod->CurrentValue);
		} else {
			return "javascript:alert(ewLanguage.Phrase(\"InvalidRecord\"));";
		}
		if (!is_null($this->com_mun_cod->CurrentValue)) {
			$sUrl .= "&com_mun_cod=" . urlencode($this->com_mun_cod->CurrentValue);
		} else {
			return "javascript:alert(ewLanguage.Phrase(\"InvalidRecord\"));";
		}
		if (!is_null($this->com_cod->CurrentValue)) {
			$sUrl .= "&com_cod=" . urlencode($this->com_cod->CurrentValue);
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
		$UrlParm = ($this->UseTokenInUrl) ? "t=comunidad" : "";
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
		$this->com_dep_cod->setDbValue($rs->fields('com_dep_cod'));
		$this->com_prv_cod->setDbValue($rs->fields('com_prv_cod'));
		$this->com_mun_cod->setDbValue($rs->fields('com_mun_cod'));
		$this->com_cor->setDbValue($rs->fields('com_cor'));
		$this->com_cod->setDbValue($rs->fields('com_cod'));
		$this->com_nom->setDbValue($rs->fields('com_nom'));
		$this->com_clo->setDbValue($rs->fields('com_clo'));
		$this->com_pob->setDbValue($rs->fields('com_pob'));
		$this->com_hom->setDbValue($rs->fields('com_hom'));
		$this->com_muj->setDbValue($rs->fields('com_muj'));
		$this->com_viv->setDbValue($rs->fields('com_viv'));
	}

	// Render list row values
	function RenderListRow() {
		global $conn, $Security;

		// Call Row Rendering event
		$this->Row_Rendering();

   // Common render codes
		// com_dep_cod

		$this->com_dep_cod->CellCssStyle = ""; $this->com_dep_cod->CellCssClass = "";
		$this->com_dep_cod->CellAttrs = array(); $this->com_dep_cod->ViewAttrs = array(); $this->com_dep_cod->EditAttrs = array();

		// com_prv_cod
		$this->com_prv_cod->CellCssStyle = ""; $this->com_prv_cod->CellCssClass = "";
		$this->com_prv_cod->CellAttrs = array(); $this->com_prv_cod->ViewAttrs = array(); $this->com_prv_cod->EditAttrs = array();

		// com_mun_cod
		$this->com_mun_cod->CellCssStyle = ""; $this->com_mun_cod->CellCssClass = "";
		$this->com_mun_cod->CellAttrs = array(); $this->com_mun_cod->ViewAttrs = array(); $this->com_mun_cod->EditAttrs = array();

		// com_cor
		$this->com_cor->CellCssStyle = ""; $this->com_cor->CellCssClass = "";
		$this->com_cor->CellAttrs = array(); $this->com_cor->ViewAttrs = array(); $this->com_cor->EditAttrs = array();

		// com_cod
		$this->com_cod->CellCssStyle = ""; $this->com_cod->CellCssClass = "";
		$this->com_cod->CellAttrs = array(); $this->com_cod->ViewAttrs = array(); $this->com_cod->EditAttrs = array();

		// com_nom
		$this->com_nom->CellCssStyle = ""; $this->com_nom->CellCssClass = "";
		$this->com_nom->CellAttrs = array(); $this->com_nom->ViewAttrs = array(); $this->com_nom->EditAttrs = array();

		// com_clo
		$this->com_clo->CellCssStyle = ""; $this->com_clo->CellCssClass = "";
		$this->com_clo->CellAttrs = array(); $this->com_clo->ViewAttrs = array(); $this->com_clo->EditAttrs = array();

		// com_pob
		$this->com_pob->CellCssStyle = ""; $this->com_pob->CellCssClass = "";
		$this->com_pob->CellAttrs = array(); $this->com_pob->ViewAttrs = array(); $this->com_pob->EditAttrs = array();

		// com_hom
		$this->com_hom->CellCssStyle = ""; $this->com_hom->CellCssClass = "";
		$this->com_hom->CellAttrs = array(); $this->com_hom->ViewAttrs = array(); $this->com_hom->EditAttrs = array();

		// com_muj
		$this->com_muj->CellCssStyle = ""; $this->com_muj->CellCssClass = "";
		$this->com_muj->CellAttrs = array(); $this->com_muj->ViewAttrs = array(); $this->com_muj->EditAttrs = array();

		// com_viv
		$this->com_viv->CellCssStyle = ""; $this->com_viv->CellCssClass = "";
		$this->com_viv->CellAttrs = array(); $this->com_viv->ViewAttrs = array(); $this->com_viv->EditAttrs = array();

		// com_dep_cod
		if (strval($this->com_dep_cod->CurrentValue) <> "") {
			$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($this->com_dep_cod->CurrentValue) . "";
		$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
		$sWhereWrk = "";
		if ($sFilterWrk <> "") {
			if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
			$sWhereWrk .= "(" . $sFilterWrk . ")";
		}
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$this->com_dep_cod->ViewValue = $rswrk->fields('dep_nom');
				$rswrk->Close();
			} else {
				$this->com_dep_cod->ViewValue = $this->com_dep_cod->CurrentValue;
			}
		} else {
			$this->com_dep_cod->ViewValue = NULL;
		}
		$this->com_dep_cod->CssStyle = "";
		$this->com_dep_cod->CssClass = "";
		$this->com_dep_cod->ViewCustomAttributes = "";

		// com_prv_cod
		if (strval($this->com_prv_cod->CurrentValue) <> "") {
			$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($this->com_prv_cod->CurrentValue) . "'";
		$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
		$sWhereWrk = "";
		if ($sFilterWrk <> "") {
			if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
			$sWhereWrk .= "(" . $sFilterWrk . ")";
		}
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$this->com_prv_cod->ViewValue = $rswrk->fields('prv_nom');
				$rswrk->Close();
			} else {
				$this->com_prv_cod->ViewValue = $this->com_prv_cod->CurrentValue;
			}
		} else {
			$this->com_prv_cod->ViewValue = NULL;
		}
		$this->com_prv_cod->CssStyle = "";
		$this->com_prv_cod->CssClass = "";
		$this->com_prv_cod->ViewCustomAttributes = "";

		// com_mun_cod
		if (strval($this->com_mun_cod->CurrentValue) <> "") {
			$sFilterWrk = "`mun_cod` = '" . ew_AdjustSql($this->com_mun_cod->CurrentValue) . "'";
		$sSqlWrk = "SELECT `mun_nom` FROM `municipio`";
		$sWhereWrk = "";
		if ($sFilterWrk <> "") {
			if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
			$sWhereWrk .= "(" . $sFilterWrk . ")";
		}
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$this->com_mun_cod->ViewValue = $rswrk->fields('mun_nom');
				$rswrk->Close();
			} else {
				$this->com_mun_cod->ViewValue = $this->com_mun_cod->CurrentValue;
			}
		} else {
			$this->com_mun_cod->ViewValue = NULL;
		}
		$this->com_mun_cod->CssStyle = "";
		$this->com_mun_cod->CssClass = "";
		$this->com_mun_cod->ViewCustomAttributes = "";

		// com_cor
		$this->com_cor->ViewValue = $this->com_cor->CurrentValue;
		$this->com_cor->CssStyle = "";
		$this->com_cor->CssClass = "";
		$this->com_cor->ViewCustomAttributes = "";

		// com_cod
		$this->com_cod->ViewValue = $this->com_cod->CurrentValue;
		$this->com_cod->CssStyle = "";
		$this->com_cod->CssClass = "";
		$this->com_cod->ViewCustomAttributes = "";

		// com_nom
		$this->com_nom->ViewValue = $this->com_nom->CurrentValue;
		$this->com_nom->CssStyle = "";
		$this->com_nom->CssClass = "";
		$this->com_nom->ViewCustomAttributes = "";

		// com_clo
		$this->com_clo->ViewValue = $this->com_clo->CurrentValue;
		$this->com_clo->CssStyle = "";
		$this->com_clo->CssClass = "";
		$this->com_clo->ViewCustomAttributes = "";

		// com_pob
		$this->com_pob->ViewValue = $this->com_pob->CurrentValue;
		$this->com_pob->CssStyle = "";
		$this->com_pob->CssClass = "";
		$this->com_pob->ViewCustomAttributes = "";

		// com_hom
		$this->com_hom->ViewValue = $this->com_hom->CurrentValue;
		$this->com_hom->CssStyle = "";
		$this->com_hom->CssClass = "";
		$this->com_hom->ViewCustomAttributes = "";

		// com_muj
		$this->com_muj->ViewValue = $this->com_muj->CurrentValue;
		$this->com_muj->CssStyle = "";
		$this->com_muj->CssClass = "";
		$this->com_muj->ViewCustomAttributes = "";

		// com_viv
		$this->com_viv->ViewValue = $this->com_viv->CurrentValue;
		$this->com_viv->CssStyle = "";
		$this->com_viv->CssClass = "";
		$this->com_viv->ViewCustomAttributes = "";

		// com_dep_cod
		$this->com_dep_cod->HrefValue = "";
		$this->com_dep_cod->TooltipValue = "";

		// com_prv_cod
		$this->com_prv_cod->HrefValue = "";
		$this->com_prv_cod->TooltipValue = "";

		// com_mun_cod
		$this->com_mun_cod->HrefValue = "";
		$this->com_mun_cod->TooltipValue = "";

		// com_cor
		$this->com_cor->HrefValue = "";
		$this->com_cor->TooltipValue = "";

		// com_cod
		$this->com_cod->HrefValue = "";
		$this->com_cod->TooltipValue = "";

		// com_nom
		$this->com_nom->HrefValue = "";
		$this->com_nom->TooltipValue = "";

		// com_clo
		$this->com_clo->HrefValue = "";
		$this->com_clo->TooltipValue = "";

		// com_pob
		$this->com_pob->HrefValue = "";
		$this->com_pob->TooltipValue = "";

		// com_hom
		$this->com_hom->HrefValue = "";
		$this->com_hom->TooltipValue = "";

		// com_muj
		$this->com_muj->HrefValue = "";
		$this->com_muj->TooltipValue = "";

		// com_viv
		$this->com_viv->HrefValue = "";
		$this->com_viv->TooltipValue = "";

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
