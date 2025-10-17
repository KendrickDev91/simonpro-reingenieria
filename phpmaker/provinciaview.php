<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "provinciainfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$provincia_view = new cprovincia_view();
$Page =& $provincia_view;

// Page init
$provincia_view->Page_Init();

// Page main
$provincia_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($provincia->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var provincia_view = new ew_Page("provincia_view");

// page properties
provincia_view.PageID = "view"; // page ID
provincia_view.FormID = "fprovinciaview"; // form ID
var EW_PAGE_ID = provincia_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
provincia_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
provincia_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
provincia_view.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<?php } ?>
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $provincia->TableCaption() ?>
<?php if ($provincia->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $provincia_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $provincia_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $provincia_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $provincia_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($provincia->Export == "") { ?>
<a href="<?php echo $provincia_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $provincia_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $provincia_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $provincia_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$provincia_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($provincia->prv_dep_cod->Visible) { // prv_dep_cod ?>
	<tr<?php echo $provincia->prv_dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_dep_cod->FldCaption() ?></td>
		<td<?php echo $provincia->prv_dep_cod->CellAttributes() ?>>
<div<?php echo $provincia->prv_dep_cod->ViewAttributes() ?>><?php echo $provincia->prv_dep_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_cod->Visible) { // prv_cod ?>
	<tr<?php echo $provincia->prv_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_cod->FldCaption() ?></td>
		<td<?php echo $provincia->prv_cod->CellAttributes() ?>>
<div<?php echo $provincia->prv_cod->ViewAttributes() ?>><?php echo $provincia->prv_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_nom->Visible) { // prv_nom ?>
	<tr<?php echo $provincia->prv_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_nom->FldCaption() ?></td>
		<td<?php echo $provincia->prv_nom->CellAttributes() ?>>
<div<?php echo $provincia->prv_nom->ViewAttributes() ?>><?php echo $provincia->prv_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_pob->Visible) { // prv_pob ?>
	<tr<?php echo $provincia->prv_pob->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_pob->FldCaption() ?></td>
		<td<?php echo $provincia->prv_pob->CellAttributes() ?>>
<div<?php echo $provincia->prv_pob->ViewAttributes() ?>><?php echo $provincia->prv_pob->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_hom->Visible) { // prv_hom ?>
	<tr<?php echo $provincia->prv_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_hom->FldCaption() ?></td>
		<td<?php echo $provincia->prv_hom->CellAttributes() ?>>
<div<?php echo $provincia->prv_hom->ViewAttributes() ?>><?php echo $provincia->prv_hom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_muj->Visible) { // prv_muj ?>
	<tr<?php echo $provincia->prv_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_muj->FldCaption() ?></td>
		<td<?php echo $provincia->prv_muj->CellAttributes() ?>>
<div<?php echo $provincia->prv_muj->ViewAttributes() ?>><?php echo $provincia->prv_muj->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($provincia->prv_viv->Visible) { // prv_viv ?>
	<tr<?php echo $provincia->prv_viv->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $provincia->prv_viv->FldCaption() ?></td>
		<td<?php echo $provincia->prv_viv->CellAttributes() ?>>
<div<?php echo $provincia->prv_viv->ViewAttributes() ?>><?php echo $provincia->prv_viv->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($provincia->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$provincia_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cprovincia_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'provincia';

	// Page object name
	var $PageObjName = 'provincia_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $provincia;
		if ($provincia->UseTokenInUrl) $PageUrl .= "t=" . $provincia->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $provincia;
		if ($provincia->UseTokenInUrl) {
			if ($objForm)
				return ($provincia->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($provincia->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cprovincia_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (provincia)
		$GLOBALS["provincia"] = new cprovincia();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'provincia', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $provincia;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$provincia->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$provincia->Export = $_POST["exporttype"];
		} else {
			$provincia->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $provincia->Export; // Get export parameter, used in header
		$gsExportFile = $provincia->TableVar; // Get export file, used in header
		if (@$_GET["prv_dep_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["prv_dep_cod"]);
		}
		if (@$_GET["prv_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["prv_cod"]);
		}
		if ($provincia->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($provincia->Export == "word") {
			header('Content-Type: application/vnd.ms-word');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.doc');
		}

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $lDisplayRecs = 1;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $lRecCnt;
	var $arRecKey = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $provincia;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["prv_dep_cod"] <> "") {
				$provincia->prv_dep_cod->setQueryStringValue($_GET["prv_dep_cod"]);
				$this->arRecKey["prv_dep_cod"] = $provincia->prv_dep_cod->QueryStringValue;
			} else {
				$sReturnUrl = "provincialist.php"; // Return to list
			}
			if (@$_GET["prv_cod"] <> "") {
				$provincia->prv_cod->setQueryStringValue($_GET["prv_cod"]);
				$this->arRecKey["prv_cod"] = $provincia->prv_cod->QueryStringValue;
			} else {
				$sReturnUrl = "provincialist.php"; // Return to list
			}

			// Get action
			$provincia->CurrentAction = "I"; // Display form
			switch ($provincia->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "provincialist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($provincia->Export, array("html","word","excel","xml","csv","email"))) {
				if ($provincia->Export == "email" && $provincia->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$provincia->setExportReturnUrl($provincia->ViewUrl()); // Add key
				$this->ExportData();
				if ($provincia->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "provincialist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$provincia->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $provincia;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$provincia->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$provincia->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $provincia->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$provincia->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$provincia->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$provincia->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $provincia;

		// Call Recordset Selecting event
		$provincia->Recordset_Selecting($provincia->CurrentFilter);

		// Load List page SQL
		$sSql = $provincia->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$provincia->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $provincia;
		$sFilter = $provincia->KeyFilter();

		// Call Row Selecting event
		$provincia->Row_Selecting($sFilter);

		// Load SQL based on filter
		$provincia->CurrentFilter = $sFilter;
		$sSql = $provincia->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$provincia->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $provincia;
		$provincia->prv_dep_cod->setDbValue($rs->fields('prv_dep_cod'));
		$provincia->prv_cod->setDbValue($rs->fields('prv_cod'));
		$provincia->prv_nom->setDbValue($rs->fields('prv_nom'));
		$provincia->prv_pob->setDbValue($rs->fields('prv_pob'));
		$provincia->prv_hom->setDbValue($rs->fields('prv_hom'));
		$provincia->prv_muj->setDbValue($rs->fields('prv_muj'));
		$provincia->prv_viv->setDbValue($rs->fields('prv_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $provincia;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "prv_dep_cod=" . urlencode($provincia->prv_dep_cod->CurrentValue) . "&prv_cod=" . urlencode($provincia->prv_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "prv_dep_cod=" . urlencode($provincia->prv_dep_cod->CurrentValue) . "&prv_cod=" . urlencode($provincia->prv_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "prv_dep_cod=" . urlencode($provincia->prv_dep_cod->CurrentValue) . "&prv_cod=" . urlencode($provincia->prv_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "prv_dep_cod=" . urlencode($provincia->prv_dep_cod->CurrentValue) . "&prv_cod=" . urlencode($provincia->prv_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "prv_dep_cod=" . urlencode($provincia->prv_dep_cod->CurrentValue) . "&prv_cod=" . urlencode($provincia->prv_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "prv_dep_cod=" . urlencode($provincia->prv_dep_cod->CurrentValue) . "&prv_cod=" . urlencode($provincia->prv_cod->CurrentValue);
		$this->AddUrl = $provincia->AddUrl();
		$this->EditUrl = $provincia->EditUrl();
		$this->CopyUrl = $provincia->CopyUrl();
		$this->DeleteUrl = $provincia->DeleteUrl();
		$this->ListUrl = $provincia->ListUrl();

		// Call Row_Rendering event
		$provincia->Row_Rendering();

		// Common render codes for all row types
		// prv_dep_cod

		$provincia->prv_dep_cod->CellCssStyle = ""; $provincia->prv_dep_cod->CellCssClass = "";
		$provincia->prv_dep_cod->CellAttrs = array(); $provincia->prv_dep_cod->ViewAttrs = array(); $provincia->prv_dep_cod->EditAttrs = array();

		// prv_cod
		$provincia->prv_cod->CellCssStyle = ""; $provincia->prv_cod->CellCssClass = "";
		$provincia->prv_cod->CellAttrs = array(); $provincia->prv_cod->ViewAttrs = array(); $provincia->prv_cod->EditAttrs = array();

		// prv_nom
		$provincia->prv_nom->CellCssStyle = ""; $provincia->prv_nom->CellCssClass = "";
		$provincia->prv_nom->CellAttrs = array(); $provincia->prv_nom->ViewAttrs = array(); $provincia->prv_nom->EditAttrs = array();

		// prv_pob
		$provincia->prv_pob->CellCssStyle = ""; $provincia->prv_pob->CellCssClass = "";
		$provincia->prv_pob->CellAttrs = array(); $provincia->prv_pob->ViewAttrs = array(); $provincia->prv_pob->EditAttrs = array();

		// prv_hom
		$provincia->prv_hom->CellCssStyle = ""; $provincia->prv_hom->CellCssClass = "";
		$provincia->prv_hom->CellAttrs = array(); $provincia->prv_hom->ViewAttrs = array(); $provincia->prv_hom->EditAttrs = array();

		// prv_muj
		$provincia->prv_muj->CellCssStyle = ""; $provincia->prv_muj->CellCssClass = "";
		$provincia->prv_muj->CellAttrs = array(); $provincia->prv_muj->ViewAttrs = array(); $provincia->prv_muj->EditAttrs = array();

		// prv_viv
		$provincia->prv_viv->CellCssStyle = ""; $provincia->prv_viv->CellCssClass = "";
		$provincia->prv_viv->CellAttrs = array(); $provincia->prv_viv->ViewAttrs = array(); $provincia->prv_viv->EditAttrs = array();
		if ($provincia->RowType == EW_ROWTYPE_VIEW) { // View row

			// prv_dep_cod
			if (strval($provincia->prv_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($provincia->prv_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$provincia->prv_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$provincia->prv_dep_cod->ViewValue = $provincia->prv_dep_cod->CurrentValue;
				}
			} else {
				$provincia->prv_dep_cod->ViewValue = NULL;
			}
			$provincia->prv_dep_cod->CssStyle = "";
			$provincia->prv_dep_cod->CssClass = "";
			$provincia->prv_dep_cod->ViewCustomAttributes = "";

			// prv_cod
			$provincia->prv_cod->ViewValue = $provincia->prv_cod->CurrentValue;
			$provincia->prv_cod->CssStyle = "";
			$provincia->prv_cod->CssClass = "";
			$provincia->prv_cod->ViewCustomAttributes = "";

			// prv_nom
			$provincia->prv_nom->ViewValue = $provincia->prv_nom->CurrentValue;
			$provincia->prv_nom->CssStyle = "";
			$provincia->prv_nom->CssClass = "";
			$provincia->prv_nom->ViewCustomAttributes = "";

			// prv_pob
			$provincia->prv_pob->ViewValue = $provincia->prv_pob->CurrentValue;
			$provincia->prv_pob->CssStyle = "";
			$provincia->prv_pob->CssClass = "";
			$provincia->prv_pob->ViewCustomAttributes = "";

			// prv_hom
			$provincia->prv_hom->ViewValue = $provincia->prv_hom->CurrentValue;
			$provincia->prv_hom->CssStyle = "";
			$provincia->prv_hom->CssClass = "";
			$provincia->prv_hom->ViewCustomAttributes = "";

			// prv_muj
			$provincia->prv_muj->ViewValue = $provincia->prv_muj->CurrentValue;
			$provincia->prv_muj->CssStyle = "";
			$provincia->prv_muj->CssClass = "";
			$provincia->prv_muj->ViewCustomAttributes = "";

			// prv_viv
			$provincia->prv_viv->ViewValue = $provincia->prv_viv->CurrentValue;
			$provincia->prv_viv->CssStyle = "";
			$provincia->prv_viv->CssClass = "";
			$provincia->prv_viv->ViewCustomAttributes = "";

			// prv_dep_cod
			$provincia->prv_dep_cod->HrefValue = "";
			$provincia->prv_dep_cod->TooltipValue = "";

			// prv_cod
			$provincia->prv_cod->HrefValue = "";
			$provincia->prv_cod->TooltipValue = "";

			// prv_nom
			$provincia->prv_nom->HrefValue = "";
			$provincia->prv_nom->TooltipValue = "";

			// prv_pob
			$provincia->prv_pob->HrefValue = "";
			$provincia->prv_pob->TooltipValue = "";

			// prv_hom
			$provincia->prv_hom->HrefValue = "";
			$provincia->prv_hom->TooltipValue = "";

			// prv_muj
			$provincia->prv_muj->HrefValue = "";
			$provincia->prv_muj->TooltipValue = "";

			// prv_viv
			$provincia->prv_viv->HrefValue = "";
			$provincia->prv_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($provincia->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$provincia->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $provincia;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $provincia->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;
		$this->SetUpStartRec(); // Set up start record position

		// Set the last record to display
		if ($this->lDisplayRecs < 0) {
			$this->lStopRec = $this->lTotalRecs;
		} else {
			$this->lStopRec = $this->lStartRec + $this->lDisplayRecs - 1;
		}
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		if ($provincia->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($provincia, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($provincia->prv_dep_cod);
				$ExportDoc->ExportCaption($provincia->prv_cod);
				$ExportDoc->ExportCaption($provincia->prv_nom);
				$ExportDoc->ExportCaption($provincia->prv_pob);
				$ExportDoc->ExportCaption($provincia->prv_hom);
				$ExportDoc->ExportCaption($provincia->prv_muj);
				$ExportDoc->ExportCaption($provincia->prv_viv);
				$ExportDoc->EndExportRow();
			}
		}

		// Move to first record
		$this->lRecCnt = $this->lStartRec - 1;
		if (!$rs->EOF) {
			$rs->MoveFirst();
			if (!$bSelectLimit && $this->lStartRec > 1)
				$rs->Move($this->lStartRec - 1);
		}
		while (!$rs->EOF && $this->lRecCnt < $this->lStopRec) {
			$this->lRecCnt++;
			if (intval($this->lRecCnt) >= intval($this->lStartRec)) {
				$this->LoadRowValues($rs);

				// Render row
				$provincia->CssClass = "";
				$provincia->CssStyle = "";
				$provincia->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($provincia->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('prv_dep_cod', $provincia->prv_dep_cod->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_cod', $provincia->prv_cod->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_nom', $provincia->prv_nom->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_pob', $provincia->prv_pob->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_hom', $provincia->prv_hom->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_muj', $provincia->prv_muj->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
					$XmlDoc->AddField('prv_viv', $provincia->prv_viv->ExportValue($provincia->Export, $provincia->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($provincia->prv_dep_cod);
					$ExportDoc->ExportField($provincia->prv_cod);
					$ExportDoc->ExportField($provincia->prv_nom);
					$ExportDoc->ExportField($provincia->prv_pob);
					$ExportDoc->ExportField($provincia->prv_hom);
					$ExportDoc->ExportField($provincia->prv_muj);
					$ExportDoc->ExportField($provincia->prv_viv);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($provincia->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($provincia->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($provincia->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($provincia->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($provincia->ExportReturnUrl());
		} else {
			echo $ExportDoc->Text;
		}
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}
}
?>
