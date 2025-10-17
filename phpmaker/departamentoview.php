<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "departamentoinfo.php" ?>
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
$departamento_view = new cdepartamento_view();
$Page =& $departamento_view;

// Page init
$departamento_view->Page_Init();

// Page main
$departamento_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($departamento->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var departamento_view = new ew_Page("departamento_view");

// page properties
departamento_view.PageID = "view"; // page ID
departamento_view.FormID = "fdepartamentoview"; // form ID
var EW_PAGE_ID = departamento_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
departamento_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
departamento_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
departamento_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $departamento->TableCaption() ?>
<?php if ($departamento->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $departamento_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $departamento_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $departamento_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $departamento_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($departamento->Export == "") { ?>
<a href="<?php echo $departamento_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $departamento_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $departamento_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $departamento_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$departamento_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($departamento->dep_pai_cod->Visible) { // dep_pai_cod ?>
	<tr<?php echo $departamento->dep_pai_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_pai_cod->FldCaption() ?></td>
		<td<?php echo $departamento->dep_pai_cod->CellAttributes() ?>>
<div<?php echo $departamento->dep_pai_cod->ViewAttributes() ?>><?php echo $departamento->dep_pai_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_cod->Visible) { // dep_cod ?>
	<tr<?php echo $departamento->dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_cod->FldCaption() ?></td>
		<td<?php echo $departamento->dep_cod->CellAttributes() ?>>
<div<?php echo $departamento->dep_cod->ViewAttributes() ?>><?php echo $departamento->dep_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_nom->Visible) { // dep_nom ?>
	<tr<?php echo $departamento->dep_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_nom->FldCaption() ?></td>
		<td<?php echo $departamento->dep_nom->CellAttributes() ?>>
<div<?php echo $departamento->dep_nom->ViewAttributes() ?>><?php echo $departamento->dep_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_abr->Visible) { // dep_abr ?>
	<tr<?php echo $departamento->dep_abr->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_abr->FldCaption() ?></td>
		<td<?php echo $departamento->dep_abr->CellAttributes() ?>>
<div<?php echo $departamento->dep_abr->ViewAttributes() ?>><?php echo $departamento->dep_abr->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_pob->Visible) { // dep_pob ?>
	<tr<?php echo $departamento->dep_pob->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_pob->FldCaption() ?></td>
		<td<?php echo $departamento->dep_pob->CellAttributes() ?>>
<div<?php echo $departamento->dep_pob->ViewAttributes() ?>><?php echo $departamento->dep_pob->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_hom->Visible) { // dep_hom ?>
	<tr<?php echo $departamento->dep_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_hom->FldCaption() ?></td>
		<td<?php echo $departamento->dep_hom->CellAttributes() ?>>
<div<?php echo $departamento->dep_hom->ViewAttributes() ?>><?php echo $departamento->dep_hom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_muj->Visible) { // dep_muj ?>
	<tr<?php echo $departamento->dep_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_muj->FldCaption() ?></td>
		<td<?php echo $departamento->dep_muj->CellAttributes() ?>>
<div<?php echo $departamento->dep_muj->ViewAttributes() ?>><?php echo $departamento->dep_muj->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($departamento->dep_viv->Visible) { // dep_viv ?>
	<tr<?php echo $departamento->dep_viv->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $departamento->dep_viv->FldCaption() ?></td>
		<td<?php echo $departamento->dep_viv->CellAttributes() ?>>
<div<?php echo $departamento->dep_viv->ViewAttributes() ?>><?php echo $departamento->dep_viv->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($departamento->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$departamento_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cdepartamento_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'departamento';

	// Page object name
	var $PageObjName = 'departamento_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $departamento;
		if ($departamento->UseTokenInUrl) $PageUrl .= "t=" . $departamento->TableVar . "&"; // Add page token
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
		global $objForm, $departamento;
		if ($departamento->UseTokenInUrl) {
			if ($objForm)
				return ($departamento->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($departamento->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cdepartamento_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (departamento)
		$GLOBALS["departamento"] = new cdepartamento();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'departamento', TRUE);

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
		global $departamento;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$departamento->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$departamento->Export = $_POST["exporttype"];
		} else {
			$departamento->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $departamento->Export; // Get export parameter, used in header
		$gsExportFile = $departamento->TableVar; // Get export file, used in header
		if (@$_GET["dep_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["dep_cod"]);
		}
		if ($departamento->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($departamento->Export == "word") {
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
		global $Language, $departamento;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["dep_cod"] <> "") {
				$departamento->dep_cod->setQueryStringValue($_GET["dep_cod"]);
				$this->arRecKey["dep_cod"] = $departamento->dep_cod->QueryStringValue;
			} else {
				$sReturnUrl = "departamentolist.php"; // Return to list
			}

			// Get action
			$departamento->CurrentAction = "I"; // Display form
			switch ($departamento->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "departamentolist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($departamento->Export, array("html","word","excel","xml","csv","email"))) {
				if ($departamento->Export == "email" && $departamento->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$departamento->setExportReturnUrl($departamento->ViewUrl()); // Add key
				$this->ExportData();
				if ($departamento->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "departamentolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$departamento->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $departamento;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$departamento->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$departamento->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $departamento->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$departamento->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$departamento->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$departamento->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $departamento;

		// Call Recordset Selecting event
		$departamento->Recordset_Selecting($departamento->CurrentFilter);

		// Load List page SQL
		$sSql = $departamento->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$departamento->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $departamento;
		$sFilter = $departamento->KeyFilter();

		// Call Row Selecting event
		$departamento->Row_Selecting($sFilter);

		// Load SQL based on filter
		$departamento->CurrentFilter = $sFilter;
		$sSql = $departamento->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$departamento->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $departamento;
		$departamento->dep_pai_cod->setDbValue($rs->fields('dep_pai_cod'));
		$departamento->dep_cod->setDbValue($rs->fields('dep_cod'));
		$departamento->dep_nom->setDbValue($rs->fields('dep_nom'));
		$departamento->dep_abr->setDbValue($rs->fields('dep_abr'));
		$departamento->dep_pob->setDbValue($rs->fields('dep_pob'));
		$departamento->dep_hom->setDbValue($rs->fields('dep_hom'));
		$departamento->dep_muj->setDbValue($rs->fields('dep_muj'));
		$departamento->dep_viv->setDbValue($rs->fields('dep_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $departamento;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "dep_cod=" . urlencode($departamento->dep_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "dep_cod=" . urlencode($departamento->dep_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "dep_cod=" . urlencode($departamento->dep_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "dep_cod=" . urlencode($departamento->dep_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "dep_cod=" . urlencode($departamento->dep_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "dep_cod=" . urlencode($departamento->dep_cod->CurrentValue);
		$this->AddUrl = $departamento->AddUrl();
		$this->EditUrl = $departamento->EditUrl();
		$this->CopyUrl = $departamento->CopyUrl();
		$this->DeleteUrl = $departamento->DeleteUrl();
		$this->ListUrl = $departamento->ListUrl();

		// Call Row_Rendering event
		$departamento->Row_Rendering();

		// Common render codes for all row types
		// dep_pai_cod

		$departamento->dep_pai_cod->CellCssStyle = ""; $departamento->dep_pai_cod->CellCssClass = "";
		$departamento->dep_pai_cod->CellAttrs = array(); $departamento->dep_pai_cod->ViewAttrs = array(); $departamento->dep_pai_cod->EditAttrs = array();

		// dep_cod
		$departamento->dep_cod->CellCssStyle = ""; $departamento->dep_cod->CellCssClass = "";
		$departamento->dep_cod->CellAttrs = array(); $departamento->dep_cod->ViewAttrs = array(); $departamento->dep_cod->EditAttrs = array();

		// dep_nom
		$departamento->dep_nom->CellCssStyle = ""; $departamento->dep_nom->CellCssClass = "";
		$departamento->dep_nom->CellAttrs = array(); $departamento->dep_nom->ViewAttrs = array(); $departamento->dep_nom->EditAttrs = array();

		// dep_abr
		$departamento->dep_abr->CellCssStyle = ""; $departamento->dep_abr->CellCssClass = "";
		$departamento->dep_abr->CellAttrs = array(); $departamento->dep_abr->ViewAttrs = array(); $departamento->dep_abr->EditAttrs = array();

		// dep_pob
		$departamento->dep_pob->CellCssStyle = ""; $departamento->dep_pob->CellCssClass = "";
		$departamento->dep_pob->CellAttrs = array(); $departamento->dep_pob->ViewAttrs = array(); $departamento->dep_pob->EditAttrs = array();

		// dep_hom
		$departamento->dep_hom->CellCssStyle = ""; $departamento->dep_hom->CellCssClass = "";
		$departamento->dep_hom->CellAttrs = array(); $departamento->dep_hom->ViewAttrs = array(); $departamento->dep_hom->EditAttrs = array();

		// dep_muj
		$departamento->dep_muj->CellCssStyle = ""; $departamento->dep_muj->CellCssClass = "";
		$departamento->dep_muj->CellAttrs = array(); $departamento->dep_muj->ViewAttrs = array(); $departamento->dep_muj->EditAttrs = array();

		// dep_viv
		$departamento->dep_viv->CellCssStyle = ""; $departamento->dep_viv->CellCssClass = "";
		$departamento->dep_viv->CellAttrs = array(); $departamento->dep_viv->ViewAttrs = array(); $departamento->dep_viv->EditAttrs = array();
		if ($departamento->RowType == EW_ROWTYPE_VIEW) { // View row

			// dep_pai_cod
			if (strval($departamento->dep_pai_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pai_cod` = " . ew_AdjustSql($departamento->dep_pai_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pai_nom` FROM `pais`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$departamento->dep_pai_cod->ViewValue = $rswrk->fields('pai_nom');
					$rswrk->Close();
				} else {
					$departamento->dep_pai_cod->ViewValue = $departamento->dep_pai_cod->CurrentValue;
				}
			} else {
				$departamento->dep_pai_cod->ViewValue = NULL;
			}
			$departamento->dep_pai_cod->CssStyle = "";
			$departamento->dep_pai_cod->CssClass = "";
			$departamento->dep_pai_cod->ViewCustomAttributes = "";

			// dep_cod
			$departamento->dep_cod->ViewValue = $departamento->dep_cod->CurrentValue;
			$departamento->dep_cod->CssStyle = "";
			$departamento->dep_cod->CssClass = "";
			$departamento->dep_cod->ViewCustomAttributes = "";

			// dep_nom
			$departamento->dep_nom->ViewValue = $departamento->dep_nom->CurrentValue;
			$departamento->dep_nom->CssStyle = "";
			$departamento->dep_nom->CssClass = "";
			$departamento->dep_nom->ViewCustomAttributes = "";

			// dep_abr
			$departamento->dep_abr->ViewValue = $departamento->dep_abr->CurrentValue;
			$departamento->dep_abr->CssStyle = "";
			$departamento->dep_abr->CssClass = "";
			$departamento->dep_abr->ViewCustomAttributes = "";

			// dep_pob
			$departamento->dep_pob->ViewValue = $departamento->dep_pob->CurrentValue;
			$departamento->dep_pob->CssStyle = "";
			$departamento->dep_pob->CssClass = "";
			$departamento->dep_pob->ViewCustomAttributes = "";

			// dep_hom
			$departamento->dep_hom->ViewValue = $departamento->dep_hom->CurrentValue;
			$departamento->dep_hom->CssStyle = "";
			$departamento->dep_hom->CssClass = "";
			$departamento->dep_hom->ViewCustomAttributes = "";

			// dep_muj
			$departamento->dep_muj->ViewValue = $departamento->dep_muj->CurrentValue;
			$departamento->dep_muj->CssStyle = "";
			$departamento->dep_muj->CssClass = "";
			$departamento->dep_muj->ViewCustomAttributes = "";

			// dep_viv
			$departamento->dep_viv->ViewValue = $departamento->dep_viv->CurrentValue;
			$departamento->dep_viv->CssStyle = "";
			$departamento->dep_viv->CssClass = "";
			$departamento->dep_viv->ViewCustomAttributes = "";

			// dep_pai_cod
			$departamento->dep_pai_cod->HrefValue = "";
			$departamento->dep_pai_cod->TooltipValue = "";

			// dep_cod
			$departamento->dep_cod->HrefValue = "";
			$departamento->dep_cod->TooltipValue = "";

			// dep_nom
			$departamento->dep_nom->HrefValue = "";
			$departamento->dep_nom->TooltipValue = "";

			// dep_abr
			$departamento->dep_abr->HrefValue = "";
			$departamento->dep_abr->TooltipValue = "";

			// dep_pob
			$departamento->dep_pob->HrefValue = "";
			$departamento->dep_pob->TooltipValue = "";

			// dep_hom
			$departamento->dep_hom->HrefValue = "";
			$departamento->dep_hom->TooltipValue = "";

			// dep_muj
			$departamento->dep_muj->HrefValue = "";
			$departamento->dep_muj->TooltipValue = "";

			// dep_viv
			$departamento->dep_viv->HrefValue = "";
			$departamento->dep_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($departamento->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$departamento->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $departamento;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $departamento->SelectRecordCount();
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
		if ($departamento->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($departamento, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($departamento->dep_pai_cod);
				$ExportDoc->ExportCaption($departamento->dep_cod);
				$ExportDoc->ExportCaption($departamento->dep_nom);
				$ExportDoc->ExportCaption($departamento->dep_abr);
				$ExportDoc->ExportCaption($departamento->dep_pob);
				$ExportDoc->ExportCaption($departamento->dep_hom);
				$ExportDoc->ExportCaption($departamento->dep_muj);
				$ExportDoc->ExportCaption($departamento->dep_viv);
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
				$departamento->CssClass = "";
				$departamento->CssStyle = "";
				$departamento->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($departamento->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('dep_pai_cod', $departamento->dep_pai_cod->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_cod', $departamento->dep_cod->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_nom', $departamento->dep_nom->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_abr', $departamento->dep_abr->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_pob', $departamento->dep_pob->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_hom', $departamento->dep_hom->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_muj', $departamento->dep_muj->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_viv', $departamento->dep_viv->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($departamento->dep_pai_cod);
					$ExportDoc->ExportField($departamento->dep_cod);
					$ExportDoc->ExportField($departamento->dep_nom);
					$ExportDoc->ExportField($departamento->dep_abr);
					$ExportDoc->ExportField($departamento->dep_pob);
					$ExportDoc->ExportField($departamento->dep_hom);
					$ExportDoc->ExportField($departamento->dep_muj);
					$ExportDoc->ExportField($departamento->dep_viv);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($departamento->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($departamento->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($departamento->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($departamento->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($departamento->ExportReturnUrl());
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
