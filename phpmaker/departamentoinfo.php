<?php

// Global variable for table object
$departamento = NULL;

//
// Table class for departamento
//
class cdepartamento {
	var $TableVar = 'departamento';
	var $TableName = 'departamento';
	var $TableType = 'TABLE';
	var $dep_pai_cod;
	var $dep_cod;
	var $dep_nom;
	var $dep_abr;
	var $dep_pob;
	var $dep_hom;
	var $dep_muj;
	var $dep_viv;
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
	function cdepartamento() {
		global $Language;

		// dep_pai_cod
		$this->dep_pai_cod = new cField('departamento', 'departamento', 'x_dep_pai_cod', 'dep_pai_cod', '`dep_pai_cod`', 18, -1, FALSE, '`dep_pai_cod`', FALSE);
		$this->dep_pai_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['dep_pai_cod'] =& $this->dep_pai_cod;

		// dep_cod
		$this->dep_cod = new cField('departamento', 'departamento', 'x_dep_cod', 'dep_cod', '`dep_cod`', 18, -1, FALSE, '`dep_cod`', FALSE);
		$this->dep_cod->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['dep_cod'] =& $this->dep_cod;

		// dep_nom
		$this->dep_nom = new cField('departamento', 'departamento', 'x_dep_nom', 'dep_nom', '`dep_nom`', 200, -1, FALSE, '`dep_nom`', FALSE);
		$this->fields['dep_nom'] =& $this->dep_nom;

		// dep_abr
		$this->dep_abr = new cField('departamento', 'departamento', 'x_dep_abr', 'dep_abr', '`dep_abr`', 200, -1, FALSE, '`dep_abr`', FALSE);
		$this->fields['dep_abr'] =& $this->dep_abr;

		// dep_pob
		$this->dep_pob = new cField('departamento', 'departamento', 'x_dep_pob', 'dep_pob', '`dep_pob`', 19, -1, FALSE, '`dep_pob`', FALSE);
		$this->dep_pob->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['dep_pob'] =& $this->dep_pob;

		// dep_hom
		$this->dep_hom = new cField('departamento', 'departamento', 'x_dep_hom', 'dep_hom', '`dep_hom`', 3, -1, FALSE, '`dep_hom`', FALSE);
		$this->dep_hom->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['dep_hom'] =& $this->dep_hom;

		// dep_muj
		$this->dep_muj = new cField('departamento', 'departamento', 'x_dep_muj', 'dep_muj', '`dep_muj`', 3, -1, FALSE, '`dep_muj`', FALSE);
		$this->dep_muj->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['dep_muj'] =& $this->dep_muj;

		// dep_viv
		$this->dep_viv = new cField('departamento', 'departamento', 'x_dep_viv', 'dep_viv', '`dep_viv`', 3, -1, FALSE, '`dep_viv`', FALSE);
		$this->dep_viv->FldDefaultErrMsg = $Language->Phrase("IncorrectInteger");
		$this->fields['dep_viv'] =& $this->dep_viv;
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
		return "departamento_Highlight";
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
		return "`departamento`";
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
		return "INSERT INTO `departamento` ($names) VALUES ($values)";
	}

	// UPDATE statement
	function UpdateSQL(&$rs) {
		global $conn;
		$SQL = "UPDATE `departamento` SET ";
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
		$SQL = "DELETE FROM `departamento` WHERE ";
		$SQL .= ew_QuotedName('dep_cod') . '=' . ew_QuotedValue($rs['dep_cod'], $this->dep_cod->FldDataType) . ' AND ';
		if (substr($SQL, -5) == " AND ") $SQL = substr($SQL, 0, strlen($SQL)-5);
		if ($this->CurrentFilter <> "")	$SQL .= " AND " . $this->CurrentFilter;
		return $SQL;
	}

	// Key filter WHERE clause
	function SqlKeyFilter() {
		return "`dep_cod` = @dep_cod@";
	}

	// Key filter
	function KeyFilter() {
		$sKeyFilter = $this->SqlKeyFilter();
		if (!is_numeric($this->dep_cod->CurrentValue))
			$sKeyFilter = "0=1"; // Invalid key
		$sKeyFilter = str_replace("@dep_cod@", ew_AdjustSql($this->dep_cod->CurrentValue), $sKeyFilter); // Replace key value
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
			return "departamentolist.php";
		}
	}

	function setReturnUrl($v) {
		$_SESSION[EW_PROJECT_NAME . "_" . $this->TableVar . "_" . EW_TABLE_RETURN_URL] = $v;
	}

	// List URL
	function ListUrl() {
		return "departamentolist.php";
	}

	// View URL
	function ViewUrl() {
		return $this->KeyUrl("departamentoview.php", $this->UrlParm());
	}

	// Add URL
	function AddUrl() {
		$AddUrl = "departamentoadd.php";
		$sUrlParm = $this->UrlParm();
		if ($sUrlParm <> "")
			$AddUrl .= "?" . $sUrlParm;
		return $AddUrl;
	}

	// Edit URL
	function EditUrl() {
		return $this->KeyUrl("departamentoedit.php", $this->UrlParm());
	}

	// Inline edit URL
	function InlineEditUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=edit"));
	}

	// Copy URL
	function CopyUrl() {
		return $this->KeyUrl("departamentoadd.php", $this->UrlParm());
	}

	// Inline copy URL
	function InlineCopyUrl() {
		return $this->KeyUrl(ew_CurrentPage(), $this->UrlParm("a=copy"));
	}

	// Delete URL
	function DeleteUrl() {
		return $this->KeyUrl("departamentodelete.php", $this->UrlParm());
	}

	// Add key value to URL
	function KeyUrl($url, $parm = "") {
		$sUrl = $url . "?";
		if ($parm <> "") $sUrl .= $parm . "&";
		if (!is_null($this->dep_cod->CurrentValue)) {
			$sUrl .= "dep_cod=" . urlencode($this->dep_cod->CurrentValue);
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
		$UrlParm = ($this->UseTokenInUrl) ? "t=departamento" : "";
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
		$this->dep_pai_cod->setDbValue($rs->fields('dep_pai_cod'));
		$this->dep_cod->setDbValue($rs->fields('dep_cod'));
		$this->dep_nom->setDbValue($rs->fields('dep_nom'));
		$this->dep_abr->setDbValue($rs->fields('dep_abr'));
		$this->dep_pob->setDbValue($rs->fields('dep_pob'));
		$this->dep_hom->setDbValue($rs->fields('dep_hom'));
		$this->dep_muj->setDbValue($rs->fields('dep_muj'));
		$this->dep_viv->setDbValue($rs->fields('dep_viv'));
	}

	// Render list row values
	function RenderListRow() {
		global $conn, $Security;

		// Call Row Rendering event
		$this->Row_Rendering();

   // Common render codes
		// dep_pai_cod

		$this->dep_pai_cod->CellCssStyle = ""; $this->dep_pai_cod->CellCssClass = "";
		$this->dep_pai_cod->CellAttrs = array(); $this->dep_pai_cod->ViewAttrs = array(); $this->dep_pai_cod->EditAttrs = array();

		// dep_cod
		$this->dep_cod->CellCssStyle = ""; $this->dep_cod->CellCssClass = "";
		$this->dep_cod->CellAttrs = array(); $this->dep_cod->ViewAttrs = array(); $this->dep_cod->EditAttrs = array();

		// dep_nom
		$this->dep_nom->CellCssStyle = ""; $this->dep_nom->CellCssClass = "";
		$this->dep_nom->CellAttrs = array(); $this->dep_nom->ViewAttrs = array(); $this->dep_nom->EditAttrs = array();

		// dep_abr
		$this->dep_abr->CellCssStyle = ""; $this->dep_abr->CellCssClass = "";
		$this->dep_abr->CellAttrs = array(); $this->dep_abr->ViewAttrs = array(); $this->dep_abr->EditAttrs = array();

		// dep_pob
		$this->dep_pob->CellCssStyle = ""; $this->dep_pob->CellCssClass = "";
		$this->dep_pob->CellAttrs = array(); $this->dep_pob->ViewAttrs = array(); $this->dep_pob->EditAttrs = array();

		// dep_hom
		$this->dep_hom->CellCssStyle = ""; $this->dep_hom->CellCssClass = "";
		$this->dep_hom->CellAttrs = array(); $this->dep_hom->ViewAttrs = array(); $this->dep_hom->EditAttrs = array();

		// dep_muj
		$this->dep_muj->CellCssStyle = ""; $this->dep_muj->CellCssClass = "";
		$this->dep_muj->CellAttrs = array(); $this->dep_muj->ViewAttrs = array(); $this->dep_muj->EditAttrs = array();

		// dep_viv
		$this->dep_viv->CellCssStyle = ""; $this->dep_viv->CellCssClass = "";
		$this->dep_viv->CellAttrs = array(); $this->dep_viv->ViewAttrs = array(); $this->dep_viv->EditAttrs = array();

		// dep_pai_cod
		if (strval($this->dep_pai_cod->CurrentValue) <> "") {
			$sFilterWrk = "`pai_cod` = " . ew_AdjustSql($this->dep_pai_cod->CurrentValue) . "";
		$sSqlWrk = "SELECT `pai_nom` FROM `pais`";
		$sWhereWrk = "";
		if ($sFilterWrk <> "") {
			if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
			$sWhereWrk .= "(" . $sFilterWrk . ")";
		}
		if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			if ($rswrk && !$rswrk->EOF) { // Lookup values found
				$this->dep_pai_cod->ViewValue = $rswrk->fields('pai_nom');
				$rswrk->Close();
			} else {
				$this->dep_pai_cod->ViewValue = $this->dep_pai_cod->CurrentValue;
			}
		} else {
			$this->dep_pai_cod->ViewValue = NULL;
		}
		$this->dep_pai_cod->CssStyle = "";
		$this->dep_pai_cod->CssClass = "";
		$this->dep_pai_cod->ViewCustomAttributes = "";

		// dep_cod
		$this->dep_cod->ViewValue = $this->dep_cod->CurrentValue;
		$this->dep_cod->CssStyle = "";
		$this->dep_cod->CssClass = "";
		$this->dep_cod->ViewCustomAttributes = "";

		// dep_nom
		$this->dep_nom->ViewValue = $this->dep_nom->CurrentValue;
		$this->dep_nom->CssStyle = "";
		$this->dep_nom->CssClass = "";
		$this->dep_nom->ViewCustomAttributes = "";

		// dep_abr
		$this->dep_abr->ViewValue = $this->dep_abr->CurrentValue;
		$this->dep_abr->CssStyle = "";
		$this->dep_abr->CssClass = "";
		$this->dep_abr->ViewCustomAttributes = "";

		// dep_pob
		$this->dep_pob->ViewValue = $this->dep_pob->CurrentValue;
		$this->dep_pob->CssStyle = "";
		$this->dep_pob->CssClass = "";
		$this->dep_pob->ViewCustomAttributes = "";

		// dep_hom
		$this->dep_hom->ViewValue = $this->dep_hom->CurrentValue;
		$this->dep_hom->CssStyle = "";
		$this->dep_hom->CssClass = "";
		$this->dep_hom->ViewCustomAttributes = "";

		// dep_muj
		$this->dep_muj->ViewValue = $this->dep_muj->CurrentValue;
		$this->dep_muj->CssStyle = "";
		$this->dep_muj->CssClass = "";
		$this->dep_muj->ViewCustomAttributes = "";

		// dep_viv
		$this->dep_viv->ViewValue = $this->dep_viv->CurrentValue;
		$this->dep_viv->CssStyle = "";
		$this->dep_viv->CssClass = "";
		$this->dep_viv->ViewCustomAttributes = "";

		// dep_pai_cod
		$this->dep_pai_cod->HrefValue = "";
		$this->dep_pai_cod->TooltipValue = "";

		// dep_cod
		$this->dep_cod->HrefValue = "";
		$this->dep_cod->TooltipValue = "";

		// dep_nom
		$this->dep_nom->HrefValue = "";
		$this->dep_nom->TooltipValue = "";

		// dep_abr
		$this->dep_abr->HrefValue = "";
		$this->dep_abr->TooltipValue = "";

		// dep_pob
		$this->dep_pob->HrefValue = "";
		$this->dep_pob->TooltipValue = "";

		// dep_hom
		$this->dep_hom->HrefValue = "";
		$this->dep_hom->TooltipValue = "";

		// dep_muj
		$this->dep_muj->HrefValue = "";
		$this->dep_muj->TooltipValue = "";

		// dep_viv
		$this->dep_viv->HrefValue = "";
		$this->dep_viv->TooltipValue = "";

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
