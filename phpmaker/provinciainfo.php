<?php

// Global variable for table object
$provincia = NULL;

//
// Table class for provincia
//
class cprovincia {
	var $TableVar = 'provincia';
	var $TableName = 'provincia';
	var $TableType = 'TABLE';
	var $prv_dep_cod;
	var $prv_cod;
	var $prv_nom;
	var $prv_pob;
	var $prv_hom;
	var $prv_muj;
	var $prv_viv;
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
	function cprovincia() {
		global $Language;

		// prv_dep_cod
		$this->prv_dep_cod = new cField('provincia', 'provincia', 'x_prv_dep_cod', 'prv_dep_cod', '`prv_dep_cod`', 18, -1, FALSE, '`prv_dep_cod`', FALSE);
		$this->prv_dep_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['prv_dep_cod'] =& $this->prv_dep_cod;

		// prv_cod
		$this->prv_cod = new cField('provincia', 'provincia', 'x_prv_cod', 'prv_cod', '`prv_cod`', 200, -1, FALSE, '`prv_cod`', FALSE);
		$this->fields['prv_cod'] =& $this->prv_cod;

		// prv_nom
		$this->prv_nom = new cField('provincia', 'provincia', 'x_prv_nom', 'prv_nom', '`prv_nom`', 200, -1, FALSE, '`prv_nom`', FALSE);
		$this->fields['prv_nom'] =& $this->prv_nom;

		// prv_pob
		$this->prv_pob = new cField('provincia', 'provincia', 'x_prv_pob', 'prv_pob', '`prv_pob`', 19, -1, FALSE, '`prv_pob`', FALSE);
		$this->prv_pob->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['prv_pob'] =& $this->prv_pob;

		// prv_hom
		$this->prv_hom = new cField('provincia', 'provincia', 'x_prv_hom', 'prv_hom', '`prv_hom`', 3, -1, FALSE, '`prv_hom`', FALSE);
		$this->prv_hom->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['prv_hom'] =& $this->prv_hom;

		// prv_muj
		$this->prv_muj = new cField('provincia', 'provincia', 'x_prv_muj', 'prv_muj', '`prv_muj`', 3, -1, FALSE, '`prv_muj`', FALSE);
		$this->prv_muj->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['prv_muj'] =& $this->prv_muj;

		// prv_viv
		$this->prv_viv = new cField('provincia', 'provincia', 'x_prv_viv', 'prv_viv', '`prv_viv`', 3, -1, FALSE, '`prv_viv`', FALSE);
		$this->prv_viv->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['prv_viv'] =& $this->prv_viv;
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
		return "provincia_Highlight";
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
		return "`provincia`";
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
		return "INSERT INTO `provincia` ($names) VALUES ($values)";
	}

	// UPDATE statement
	function UpdateSQL(&$rs) {
		global $conn;
		$SQL = "UPDATE `provincia` SET ";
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
		$SQL = "DELETE FROM `provincia` WHERE ";
		$SQL .= ew_QuotedName('prv_dep_cod') . '=' . ew_QuotedValue($rs['prv_dep_cod'], $this->prv_dep_cod->FldDataType) . ' AND ';
		$SQL .= ew_QuotedName('prv_cod') . '=' . ew_QuotedValue($rs['prv_cod'], $this->prv_cod->FldDataType) . ' AND ';
		if (substr($SQL, -5) == " AND ") $SQL = substr($SQL, 0, strlen($SQL)-5);
		if ($this->CurrentFilter <> "")	$SQL .= " AND " . $this->CurrentFilter;
		return $SQL;
	}

	// Key filter WHERE clause
	function SqlKeyFilter() {
		return "`prv_dep_cod` = @prv_dep_cod@ AND `prv_cod` = '@prv_cod@'";
	}

	// Key filter
	function KeyFilter() {
		$sKeyFilter = $this->SqlKeyFilter();
		if (!is_numeric($this->prv_dep_cod->CurrentValue))
			$sKeyFilter = "0=1"; // Invalid key
		$sKeyFilter = str_replace("@prv_dep_cod@", ew_AdjustSql($this->prv_dep_cod->CurrentValue), $sKeyFilter); // Replace key value
		$sKeyFilter = str_replace("@prv_cod@", ew_AdjustSql($this->prv_cod->CurrentValue), $sKeyFilter); // Replace key value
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
			return "provincialist.php";
		}
	}

	function setReturnUrl($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL] = $v;
	}

	// List URL
	function ListUrl() {
		return "provincialist.php";
	}

	// View URL
	function ViewUrl() {
		return $this->KeyUrl("provinciaview.php", $this->UrlParm());
	}

	// Add URL
	function AddUrl() {
		$AddUrl = "provinciaadd.php";
		$sUrlParm = $this->UrlParm();
		if ($sUrlParm <> "")
			$AddUrl .= "?" . $sUrlParm;
		return $AddUrl;
	}

	// Edit URL
	function EditUrl() {
		return $this->KeyUrl("provinciaedit.php", $this->UrlParm());
	}

	// Inline edit URL
	function InlineEditUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=edit"));
	}

	// Copy URL
	function CopyUrl() {
		return $this->KeyUrl("provinciaadd.php", $this->UrlParm());
	}

	// Inline copy URL
	function InlineCopyUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=copy"));
	}

	// Delete URL
	function DeleteUrl() {
		return $this->KeyUrl("provinciadelete.php", $this->UrlParm());
	}

	// Add key value to URL
	function KeyUrl($url, $parm = "") {
		$sUrl = $url . "?";
		if ($parm <> "") $sUrl .= $parm . "&";
		if (!is_null($this->prv_dep_cod->CurrentValue)) {
			$sUrl .= "prv_dep_cod=" . urlencode($this->prv_dep_cod->CurrentValue);
		} else {
			return "javascript:alert(ewLanguage.Phrase(\"InvalidRecord\"));";
		}
		if (!is_null($this->prv_cod->CurrentValue)) {
			$sUrl .= "&prv_cod=" . urlencode($this->prv_cod->CurrentValue);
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
		$UrlParm = ($this->UseTokenInUrl) ? "t=provincia" : "";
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
		$this->prv_dep_cod->setDbValue($rs->fields('prv_dep_cod'));
		$this->prv_cod->setDbValue($rs->fields('prv_cod'));
		$this->prv_nom->setDbValue($rs->fields('prv_nom'));
		$this->prv_pob->setDbValue($rs->fields('prv_pob'));
		$this->prv_hom->setDbValue($rs->fields('prv_hom'));
		$this->prv_muj->setDbValue($rs->fields('prv_muj'));
		$this->prv_viv->setDbValue($rs->fields('prv_viv'));
	}

	// Render list row values
	function RenderListRow() {
		global $conn, $Security;

		// Call Row Rendering event
		$this->Row_Rendering();

   // Common render codes
		// prv_dep_cod

		$this->prv_dep_cod->CellCssStyle = ""; $this->prv_dep_cod->CellCssClass = "";
		$this->prv_dep_cod->CellAttrs = array(); $this->prv_dep_cod->ViewAttrs = array(); $this->prv_dep_cod->EditAttrs = array();

		// prv_cod
		$this->prv_cod->CellCssStyle = ""; $this->prv_cod->CellCssClass = "";
		$this->prv_cod->CellAttrs = array(); $this->prv_cod->ViewAttrs = array(); $this->prv_cod->EditAttrs = array();

		// prv_nom
		$this->prv_nom->CellCssStyle = ""; $this->prv_nom->CellCssClass = "";
		$this->prv_nom->CellAttrs = array(); $this->prv_nom->ViewAttrs = array(); $this->prv_nom->EditAttrs = array();

		// prv_pob
		$this->prv_pob->CellCssStyle = ""; $this->prv_pob->CellCssClass = "";
		$this->prv_pob->CellAttrs = array(); $this->prv_pob->ViewAttrs = array(); $this->prv_pob->EditAttrs = array();

		// prv_hom
		$this->prv_hom->CellCssStyle = ""; $this->prv_hom->CellCssClass = "";
		$this->prv_hom->CellAttrs = array(); $this->prv_hom->ViewAttrs = array(); $this->prv_hom->EditAttrs = array();

		// prv_muj
		$this->prv_muj->CellCssStyle = ""; $this->prv_muj->CellCssClass = "";
		$this->prv_muj->CellAttrs = array(); $this->prv_muj->ViewAttrs = array(); $this->prv_muj->EditAttrs = array();

		// prv_viv
		$this->prv_viv->CellCssStyle = ""; $this->prv_viv->CellCssClass = "";
		$this->prv_viv->CellAttrs = array(); $this->prv_viv->ViewAttrs = array(); $this->prv_viv->EditAttrs = array();

		// prv_dep_cod
		if (strval($this->prv_dep_cod->CurrentValue) <> "") {
			$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($this->prv_dep_cod->CurrentValue) . "";
		$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
		$sWhereWrk = "";
		if ($sFilterWrk <> "") {
			if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
			$sWhereWrk .= "(" . $sFilterWrk . ")";
		}
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$this->prv_dep_cod->ViewValue = $rswrk->fields('dep_nom');
				$rswrk->Close();
			} else {
				$this->prv_dep_cod->ViewValue = $this->prv_dep_cod->CurrentValue;
			}
		} else {
			$this->prv_dep_cod->ViewValue = NULL;
		}
		$this->prv_dep_cod->CssStyle = "";
		$this->prv_dep_cod->CssClass = "";
		$this->prv_dep_cod->ViewCustomAttributes = "";

		// prv_cod
		$this->prv_cod->ViewValue = $this->prv_cod->CurrentValue;
		$this->prv_cod->CssStyle = "";
		$this->prv_cod->CssClass = "";
		$this->prv_cod->ViewCustomAttributes = "";

		// prv_nom
		$this->prv_nom->ViewValue = $this->prv_nom->CurrentValue;
		$this->prv_nom->CssStyle = "";
		$this->prv_nom->CssClass = "";
		$this->prv_nom->ViewCustomAttributes = "";

		// prv_pob
		$this->prv_pob->ViewValue = $this->prv_pob->CurrentValue;
		$this->prv_pob->CssStyle = "";
		$this->prv_pob->CssClass = "";
		$this->prv_pob->ViewCustomAttributes = "";

		// prv_hom
		$this->prv_hom->ViewValue = $this->prv_hom->CurrentValue;
		$this->prv_hom->CssStyle = "";
		$this->prv_hom->CssClass = "";
		$this->prv_hom->ViewCustomAttributes = "";

		// prv_muj
		$this->prv_muj->ViewValue = $this->prv_muj->CurrentValue;
		$this->prv_muj->CssStyle = "";
		$this->prv_muj->CssClass = "";
		$this->prv_muj->ViewCustomAttributes = "";

		// prv_viv
		$this->prv_viv->ViewValue = $this->prv_viv->CurrentValue;
		$this->prv_viv->CssStyle = "";
		$this->prv_viv->CssClass = "";
		$this->prv_viv->ViewCustomAttributes = "";

		// prv_dep_cod
		$this->prv_dep_cod->HrefValue = "";
		$this->prv_dep_cod->TooltipValue = "";

		// prv_cod
		$this->prv_cod->HrefValue = "";
		$this->prv_cod->TooltipValue = "";

		// prv_nom
		$this->prv_nom->HrefValue = "";
		$this->prv_nom->TooltipValue = "";

		// prv_pob
		$this->prv_pob->HrefValue = "";
		$this->prv_pob->TooltipValue = "";

		// prv_hom
		$this->prv_hom->HrefValue = "";
		$this->prv_hom->TooltipValue = "";

		// prv_muj
		$this->prv_muj->HrefValue = "";
		$this->prv_muj->TooltipValue = "";

		// prv_viv
		$this->prv_viv->HrefValue = "";
		$this->prv_viv->TooltipValue = "";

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
