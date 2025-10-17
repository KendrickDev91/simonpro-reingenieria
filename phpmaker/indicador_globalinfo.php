<?php

// Global variable for table object
$indicador_global = NULL;

//
// Table class for indicador_global
//
class cindicador_global {
	var $TableVar = 'indicador_global';
	var $TableName = 'indicador_global';
	var $TableType = 'TABLE';
	var $igl_cod;
	var $igl_uni_cod;
	var $igl_nom;
	var $igl_des;
	var $igl_def;
	var $igl_mca;
	var $igl_mve;
	var $igl_fue;
	var $igl_tip;
	var $igl_cal;
	var $igl_ord;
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
	function cindicador_global() {
		global $Language;

		// igl_cod
		$this->igl_cod = new cField('indicador_global', 'indicador_global', 'x_igl_cod', 'igl_cod', '`igl_cod`', 19, -1, FALSE, '`igl_cod`', FALSE);
		$this->igl_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['igl_cod'] =& $this->igl_cod;

		// igl_uni_cod
		$this->igl_uni_cod = new cField('indicador_global', 'indicador_global', 'x_igl_uni_cod', 'igl_uni_cod', '`igl_uni_cod`', 18, -1, FALSE, '`igl_uni_cod`', FALSE);
		$this->igl_uni_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['igl_uni_cod'] =& $this->igl_uni_cod;

		// igl_nom
		$this->igl_nom = new cField('indicador_global', 'indicador_global', 'x_igl_nom', 'igl_nom', '`igl_nom`', 201, -1, FALSE, '`igl_nom`', FALSE);
		$this->fields['igl_nom'] =& $this->igl_nom;

		// igl_des
		$this->igl_des = new cField('indicador_global', 'indicador_global', 'x_igl_des', 'igl_des', '`igl_des`', 201, -1, FALSE, '`igl_des`', FALSE);
		$this->fields['igl_des'] =& $this->igl_des;

		// igl_def
		$this->igl_def = new cField('indicador_global', 'indicador_global', 'x_igl_def', 'igl_def', '`igl_def`', 201, -1, FALSE, '`igl_def`', FALSE);
		$this->fields['igl_def'] =& $this->igl_def;

		// igl_mca
		$this->igl_mca = new cField('indicador_global', 'indicador_global', 'x_igl_mca', 'igl_mca', '`igl_mca`', 201, -1, FALSE, '`igl_mca`', FALSE);
		$this->fields['igl_mca'] =& $this->igl_mca;

		// igl_mve
		$this->igl_mve = new cField('indicador_global', 'indicador_global', 'x_igl_mve', 'igl_mve', '`igl_mve`', 201, -1, FALSE, '`igl_mve`', FALSE);
		$this->fields['igl_mve'] =& $this->igl_mve;

		// igl_fue
		$this->igl_fue = new cField('indicador_global', 'indicador_global', 'x_igl_fue', 'igl_fue', '`igl_fue`', 201, -1, FALSE, '`igl_fue`', FALSE);
		$this->fields['igl_fue'] =& $this->igl_fue;

		// igl_tip
		$this->igl_tip = new cField('indicador_global', 'indicador_global', 'x_igl_tip', 'igl_tip', '`igl_tip`', 2, -1, FALSE, '`igl_tip`', FALSE);
		$this->igl_tip->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['igl_tip'] =& $this->igl_tip;

		// igl_cal
		$this->igl_cal = new cField('indicador_global', 'indicador_global', 'x_igl_cal', 'igl_cal', '`igl_cal`', 200, -1, FALSE, '`igl_cal`', FALSE);
		$this->fields['igl_cal'] =& $this->igl_cal;

		// igl_ord
		$this->igl_ord = new cField('indicador_global', 'indicador_global', 'x_igl_ord', 'igl_ord', '`igl_ord`', 3, -1, FALSE, '`igl_ord`', FALSE);
		$this->igl_ord->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['igl_ord'] =& $this->igl_ord;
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
		return "indicador_global_Highlight";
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
		return "`indicador_global`";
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
		return "INSERT INTO `indicador_global` ($names) VALUES ($values)";
	}

	// UPDATE statement
	function UpdateSQL(&$rs) {
		global $conn;
		$SQL = "UPDATE `indicador_global` SET ";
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
		$SQL = "DELETE FROM `indicador_global` WHERE ";
		$SQL .= ew_QuotedName('igl_cod') . '=' . ew_QuotedValue($rs['igl_cod'], $this->igl_cod->FldDataType) . ' AND ';
		if (substr($SQL, -5) == " AND ") $SQL = substr($SQL, 0, strlen($SQL)-5);
		if ($this->CurrentFilter <> "")	$SQL .= " AND " . $this->CurrentFilter;
		return $SQL;
	}

	// Key filter WHERE clause
	function SqlKeyFilter() {
		return "`igl_cod` = @igl_cod@";
	}

	// Key filter
	function KeyFilter() {
		$sKeyFilter = $this->SqlKeyFilter();
		if (!is_numeric($this->igl_cod->CurrentValue))
			$sKeyFilter = "0=1"; // Invalid key
		$sKeyFilter = str_replace("@igl_cod@", ew_AdjustSql($this->igl_cod->CurrentValue), $sKeyFilter); // Replace key value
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
			return "indicador_globallist.php";
		}
	}

	function setReturnUrl($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL] = $v;
	}

	// List URL
	function ListUrl() {
		return "indicador_globallist.php";
	}

	// View URL
	function ViewUrl() {
		return $this->KeyUrl("indicador_globalview.php", $this->UrlParm());
	}

	// Add URL
	function AddUrl() {
		$AddUrl = "indicador_globaladd.php";
		$sUrlParm = $this->UrlParm();
		if ($sUrlParm <> "")
			$AddUrl .= "?" . $sUrlParm;
		return $AddUrl;
	}

	// Edit URL
	function EditUrl() {
		return $this->KeyUrl("indicador_globaledit.php", $this->UrlParm());
	}

	// Inline edit URL
	function InlineEditUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=edit"));
	}

	// Copy URL
	function CopyUrl() {
		return $this->KeyUrl("indicador_globaladd.php", $this->UrlParm());
	}

	// Inline copy URL
	function InlineCopyUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=copy"));
	}

	// Delete URL
	function DeleteUrl() {
		return $this->KeyUrl("indicador_globaldelete.php", $this->UrlParm());
	}

	// Add key value to URL
	function KeyUrl($url, $parm = "") {
		$sUrl = $url . "?";
		if ($parm <> "") $sUrl .= $parm . "&";
		if (!is_null($this->igl_cod->CurrentValue)) {
			$sUrl .= "igl_cod=" . urlencode($this->igl_cod->CurrentValue);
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
		$UrlParm = ($this->UseTokenInUrl) ? "t=indicador_global" : "";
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
		$this->igl_cod->setDbValue($rs->fields('igl_cod'));
		$this->igl_uni_cod->setDbValue($rs->fields('igl_uni_cod'));
		$this->igl_nom->setDbValue($rs->fields('igl_nom'));
		$this->igl_des->setDbValue($rs->fields('igl_des'));
		$this->igl_def->setDbValue($rs->fields('igl_def'));
		$this->igl_mca->setDbValue($rs->fields('igl_mca'));
		$this->igl_mve->setDbValue($rs->fields('igl_mve'));
		$this->igl_fue->setDbValue($rs->fields('igl_fue'));
		$this->igl_tip->setDbValue($rs->fields('igl_tip'));
		$this->igl_cal->setDbValue($rs->fields('igl_cal'));
		$this->igl_ord->setDbValue($rs->fields('igl_ord'));
	}

	// Render list row values
	function RenderListRow() {
		global $conn, $Security;

		// Call Row Rendering event
		$this->Row_Rendering();

   // Common render codes
		// igl_cod

		$this->igl_cod->CellCssStyle = ""; $this->igl_cod->CellCssClass = "";
		$this->igl_cod->CellAttrs = array(); $this->igl_cod->ViewAttrs = array(); $this->igl_cod->EditAttrs = array();

		// igl_uni_cod
		$this->igl_uni_cod->CellCssStyle = ""; $this->igl_uni_cod->CellCssClass = "";
		$this->igl_uni_cod->CellAttrs = array(); $this->igl_uni_cod->ViewAttrs = array(); $this->igl_uni_cod->EditAttrs = array();

		// igl_nom
		$this->igl_nom->CellCssStyle = ""; $this->igl_nom->CellCssClass = "";
		$this->igl_nom->CellAttrs = array(); $this->igl_nom->ViewAttrs = array(); $this->igl_nom->EditAttrs = array();

		// igl_des
		$this->igl_des->CellCssStyle = ""; $this->igl_des->CellCssClass = "";
		$this->igl_des->CellAttrs = array(); $this->igl_des->ViewAttrs = array(); $this->igl_des->EditAttrs = array();

		// igl_def
		$this->igl_def->CellCssStyle = ""; $this->igl_def->CellCssClass = "";
		$this->igl_def->CellAttrs = array(); $this->igl_def->ViewAttrs = array(); $this->igl_def->EditAttrs = array();

		// igl_mca
		$this->igl_mca->CellCssStyle = ""; $this->igl_mca->CellCssClass = "";
		$this->igl_mca->CellAttrs = array(); $this->igl_mca->ViewAttrs = array(); $this->igl_mca->EditAttrs = array();

		// igl_mve
		$this->igl_mve->CellCssStyle = ""; $this->igl_mve->CellCssClass = "";
		$this->igl_mve->CellAttrs = array(); $this->igl_mve->ViewAttrs = array(); $this->igl_mve->EditAttrs = array();

		// igl_fue
		$this->igl_fue->CellCssStyle = ""; $this->igl_fue->CellCssClass = "";
		$this->igl_fue->CellAttrs = array(); $this->igl_fue->ViewAttrs = array(); $this->igl_fue->EditAttrs = array();

		// igl_tip
		$this->igl_tip->CellCssStyle = ""; $this->igl_tip->CellCssClass = "";
		$this->igl_tip->CellAttrs = array(); $this->igl_tip->ViewAttrs = array(); $this->igl_tip->EditAttrs = array();

		// igl_cal
		$this->igl_cal->CellCssStyle = ""; $this->igl_cal->CellCssClass = "";
		$this->igl_cal->CellAttrs = array(); $this->igl_cal->ViewAttrs = array(); $this->igl_cal->EditAttrs = array();

		// igl_ord
		$this->igl_ord->CellCssStyle = ""; $this->igl_ord->CellCssClass = "";
		$this->igl_ord->CellAttrs = array(); $this->igl_ord->ViewAttrs = array(); $this->igl_ord->EditAttrs = array();

		// igl_cod
		$this->igl_cod->ViewValue = $this->igl_cod->CurrentValue;
		$this->igl_cod->CssStyle = "";
		$this->igl_cod->CssClass = "";
		$this->igl_cod->ViewCustomAttributes = "";

		// igl_uni_cod
		if (strval($this->igl_uni_cod->CurrentValue) <> "") {
			$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($this->igl_uni_cod->CurrentValue) . "";
		$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
		$sWhereWrk = "";
		if ($sFilterWrk <> "") {
			if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
			$sWhereWrk .= "(" . $sFilterWrk . ")";
		}
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$this->igl_uni_cod->ViewValue = $rswrk->fields('uni_nom');
				$rswrk->Close();
			} else {
				$this->igl_uni_cod->ViewValue = $this->igl_uni_cod->CurrentValue;
			}
		} else {
			$this->igl_uni_cod->ViewValue = NULL;
		}
		$this->igl_uni_cod->CssStyle = "";
		$this->igl_uni_cod->CssClass = "";
		$this->igl_uni_cod->ViewCustomAttributes = "";

		// igl_nom
		$this->igl_nom->ViewValue = $this->igl_nom->CurrentValue;
		$this->igl_nom->CssStyle = "";
		$this->igl_nom->CssClass = "";
		$this->igl_nom->ViewCustomAttributes = "";

		// igl_des
		$this->igl_des->ViewValue = $this->igl_des->CurrentValue;
		$this->igl_des->CssStyle = "";
		$this->igl_des->CssClass = "";
		$this->igl_des->ViewCustomAttributes = "";

		// igl_def
		$this->igl_def->ViewValue = $this->igl_def->CurrentValue;
		$this->igl_def->CssStyle = "";
		$this->igl_def->CssClass = "";
		$this->igl_def->ViewCustomAttributes = "";

		// igl_mca
		$this->igl_mca->ViewValue = $this->igl_mca->CurrentValue;
		$this->igl_mca->CssStyle = "";
		$this->igl_mca->CssClass = "";
		$this->igl_mca->ViewCustomAttributes = "";

		// igl_mve
		$this->igl_mve->ViewValue = $this->igl_mve->CurrentValue;
		$this->igl_mve->CssStyle = "";
		$this->igl_mve->CssClass = "";
		$this->igl_mve->ViewCustomAttributes = "";

		// igl_fue
		$this->igl_fue->ViewValue = $this->igl_fue->CurrentValue;
		$this->igl_fue->CssStyle = "";
		$this->igl_fue->CssClass = "";
		$this->igl_fue->ViewCustomAttributes = "";

		// igl_tip
		if (strval($this->igl_tip->CurrentValue) <> "") {
			switch ($this->igl_tip->CurrentValue) {
				case "1":
					$this->igl_tip->ViewValue = "Acumulable";
					break;
				case "0":
					$this->igl_tip->ViewValue = "No acumulable";
					break;
				default:
					$this->igl_tip->ViewValue = $this->igl_tip->CurrentValue;
			}
		} else {
			$this->igl_tip->ViewValue = NULL;
		}
		$this->igl_tip->CssStyle = "";
		$this->igl_tip->CssClass = "";
		$this->igl_tip->ViewCustomAttributes = "";

		// igl_cal
		if (strval($this->igl_cal->CurrentValue) <> "") {
			switch ($this->igl_cal->CurrentValue) {
				case "MAX":
					$this->igl_cal->ViewValue = "Maximo";
					break;
				case "MIN":
					$this->igl_cal->ViewValue = "Minimo";
					break;
				case "AVG":
					$this->igl_cal->ViewValue = "Promedio";
					break;
				case "SUM":
					$this->igl_cal->ViewValue = "Suma";
					break;
				default:
					$this->igl_cal->ViewValue = $this->igl_cal->CurrentValue;
			}
		} else {
			$this->igl_cal->ViewValue = NULL;
		}
		$this->igl_cal->CssStyle = "";
		$this->igl_cal->CssClass = "";
		$this->igl_cal->ViewCustomAttributes = "";

		// igl_ord
		$this->igl_ord->ViewValue = $this->igl_ord->CurrentValue;
		$this->igl_ord->ViewValue = ew_FormatNumber($this->igl_ord->ViewValue, 0, -2, 0, -2);
		$this->igl_ord->CssStyle = "";
		$this->igl_ord->CssClass = "";
		$this->igl_ord->ViewCustomAttributes = "";

		// igl_cod
		$this->igl_cod->HrefValue = "";
		$this->igl_cod->TooltipValue = "";

		// igl_uni_cod
		$this->igl_uni_cod->HrefValue = "";
		$this->igl_uni_cod->TooltipValue = "";

		// igl_nom
		$this->igl_nom->HrefValue = "";
		$this->igl_nom->TooltipValue = "";

		// igl_des
		$this->igl_des->HrefValue = "";
		$this->igl_des->TooltipValue = "";

		// igl_def
		$this->igl_def->HrefValue = "";
		$this->igl_def->TooltipValue = "";

		// igl_mca
		$this->igl_mca->HrefValue = "";
		$this->igl_mca->TooltipValue = "";

		// igl_mve
		$this->igl_mve->HrefValue = "";
		$this->igl_mve->TooltipValue = "";

		// igl_fue
		$this->igl_fue->HrefValue = "";
		$this->igl_fue->TooltipValue = "";

		// igl_tip
		$this->igl_tip->HrefValue = "";
		$this->igl_tip->TooltipValue = "";

		// igl_cal
		$this->igl_cal->HrefValue = "";
		$this->igl_cal->TooltipValue = "";

		// igl_ord
		$this->igl_ord->HrefValue = "";
		$this->igl_ord->TooltipValue = "";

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
