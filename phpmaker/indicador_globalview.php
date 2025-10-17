<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "indicador_globalinfo.php" ?>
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
$indicador_global_view = new cindicador_global_view();
$Page =& $indicador_global_view;

// Page init
$indicador_global_view->Page_Init();

// Page main
$indicador_global_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($indicador_global->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var indicador_global_view = new ew_Page("indicador_global_view");

// page properties
indicador_global_view.PageID = "view"; // page ID
indicador_global_view.FormID = "findicador_globalview"; // form ID
var EW_PAGE_ID = indicador_global_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
indicador_global_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
indicador_global_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
indicador_global_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $indicador_global->TableCaption() ?>
<?php if ($indicador_global->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $indicador_global_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $indicador_global_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $indicador_global_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $indicador_global_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($indicador_global->Export == "") { ?>
<a href="<?php echo $indicador_global_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $indicador_global_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $indicador_global_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $indicador_global_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$indicador_global_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($indicador_global->igl_cod->Visible) { // igl_cod ?>
	<tr<?php echo $indicador_global->igl_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_cod->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_cod->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_cod->ViewAttributes() ?>><?php echo $indicador_global->igl_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_uni_cod->Visible) { // igl_uni_cod ?>
	<tr<?php echo $indicador_global->igl_uni_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_uni_cod->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_uni_cod->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_uni_cod->ViewAttributes() ?>><?php echo $indicador_global->igl_uni_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_nom->Visible) { // igl_nom ?>
	<tr<?php echo $indicador_global->igl_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_nom->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_nom->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_nom->ViewAttributes() ?>><?php echo $indicador_global->igl_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_des->Visible) { // igl_des ?>
	<tr<?php echo $indicador_global->igl_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_des->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_des->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_des->ViewAttributes() ?>><?php echo $indicador_global->igl_des->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_def->Visible) { // igl_def ?>
	<tr<?php echo $indicador_global->igl_def->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_def->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_def->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_def->ViewAttributes() ?>><?php echo $indicador_global->igl_def->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_mca->Visible) { // igl_mca ?>
	<tr<?php echo $indicador_global->igl_mca->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_mca->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_mca->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_mca->ViewAttributes() ?>><?php echo $indicador_global->igl_mca->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_mve->Visible) { // igl_mve ?>
	<tr<?php echo $indicador_global->igl_mve->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_mve->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_mve->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_mve->ViewAttributes() ?>><?php echo $indicador_global->igl_mve->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_fue->Visible) { // igl_fue ?>
	<tr<?php echo $indicador_global->igl_fue->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_fue->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_fue->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_fue->ViewAttributes() ?>><?php echo $indicador_global->igl_fue->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_tip->Visible) { // igl_tip ?>
	<tr<?php echo $indicador_global->igl_tip->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_tip->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_tip->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_tip->ViewAttributes() ?>><?php echo $indicador_global->igl_tip->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_cal->Visible) { // igl_cal ?>
	<tr<?php echo $indicador_global->igl_cal->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_cal->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_cal->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_cal->ViewAttributes() ?>><?php echo $indicador_global->igl_cal->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($indicador_global->igl_ord->Visible) { // igl_ord ?>
	<tr<?php echo $indicador_global->igl_ord->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $indicador_global->igl_ord->FldCaption() ?></td>
		<td<?php echo $indicador_global->igl_ord->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_ord->ViewAttributes() ?>><?php echo $indicador_global->igl_ord->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($indicador_global->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$indicador_global_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cindicador_global_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'indicador_global';

	// Page object name
	var $PageObjName = 'indicador_global_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $indicador_global;
		if ($indicador_global->UseTokenInUrl) $PageUrl .= "t=" . $indicador_global->TableVar . "&"; // Add page token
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
		global $objForm, $indicador_global;
		if ($indicador_global->UseTokenInUrl) {
			if ($objForm)
				return ($indicador_global->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($indicador_global->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cindicador_global_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (indicador_global)
		$GLOBALS["indicador_global"] = new cindicador_global();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'indicador_global', TRUE);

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
		global $indicador_global;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$indicador_global->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$indicador_global->Export = $_POST["exporttype"];
		} else {
			$indicador_global->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $indicador_global->Export; // Get export parameter, used in header
		$gsExportFile = $indicador_global->TableVar; // Get export file, used in header
		if (@$_GET["igl_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["igl_cod"]);
		}
		if ($indicador_global->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($indicador_global->Export == "word") {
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
		global $Language, $indicador_global;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["igl_cod"] <> "") {
				$indicador_global->igl_cod->setQueryStringValue($_GET["igl_cod"]);
				$this->arRecKey["igl_cod"] = $indicador_global->igl_cod->QueryStringValue;
			} else {
				$sReturnUrl = "indicador_globallist.php"; // Return to list
			}

			// Get action
			$indicador_global->CurrentAction = "I"; // Display form
			switch ($indicador_global->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "indicador_globallist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($indicador_global->Export, array("html","word","excel","xml","csv","email"))) {
				if ($indicador_global->Export == "email" && $indicador_global->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$indicador_global->setExportReturnUrl($indicador_global->ViewUrl()); // Add key
				$this->ExportData();
				if ($indicador_global->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "indicador_globallist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$indicador_global->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $indicador_global;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$indicador_global->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$indicador_global->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $indicador_global->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$indicador_global->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$indicador_global->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$indicador_global->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $indicador_global;

		// Call Recordset Selecting event
		$indicador_global->Recordset_Selecting($indicador_global->CurrentFilter);

		// Load List page SQL
		$sSql = $indicador_global->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$indicador_global->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $indicador_global;
		$sFilter = $indicador_global->KeyFilter();

		// Call Row Selecting event
		$indicador_global->Row_Selecting($sFilter);

		// Load SQL based on filter
		$indicador_global->CurrentFilter = $sFilter;
		$sSql = $indicador_global->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$indicador_global->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $indicador_global;
		$indicador_global->igl_cod->setDbValue($rs->fields('igl_cod'));
		$indicador_global->igl_uni_cod->setDbValue($rs->fields('igl_uni_cod'));
		$indicador_global->igl_nom->setDbValue($rs->fields('igl_nom'));
		$indicador_global->igl_des->setDbValue($rs->fields('igl_des'));
		$indicador_global->igl_def->setDbValue($rs->fields('igl_def'));
		$indicador_global->igl_mca->setDbValue($rs->fields('igl_mca'));
		$indicador_global->igl_mve->setDbValue($rs->fields('igl_mve'));
		$indicador_global->igl_fue->setDbValue($rs->fields('igl_fue'));
		$indicador_global->igl_tip->setDbValue($rs->fields('igl_tip'));
		$indicador_global->igl_cal->setDbValue($rs->fields('igl_cal'));
		$indicador_global->igl_ord->setDbValue($rs->fields('igl_ord'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $indicador_global;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "igl_cod=" . urlencode($indicador_global->igl_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "igl_cod=" . urlencode($indicador_global->igl_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "igl_cod=" . urlencode($indicador_global->igl_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "igl_cod=" . urlencode($indicador_global->igl_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "igl_cod=" . urlencode($indicador_global->igl_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "igl_cod=" . urlencode($indicador_global->igl_cod->CurrentValue);
		$this->AddUrl = $indicador_global->AddUrl();
		$this->EditUrl = $indicador_global->EditUrl();
		$this->CopyUrl = $indicador_global->CopyUrl();
		$this->DeleteUrl = $indicador_global->DeleteUrl();
		$this->ListUrl = $indicador_global->ListUrl();

		// Call Row_Rendering event
		$indicador_global->Row_Rendering();

		// Common render codes for all row types
		// igl_cod

		$indicador_global->igl_cod->CellCssStyle = ""; $indicador_global->igl_cod->CellCssClass = "";
		$indicador_global->igl_cod->CellAttrs = array(); $indicador_global->igl_cod->ViewAttrs = array(); $indicador_global->igl_cod->EditAttrs = array();

		// igl_uni_cod
		$indicador_global->igl_uni_cod->CellCssStyle = ""; $indicador_global->igl_uni_cod->CellCssClass = "";
		$indicador_global->igl_uni_cod->CellAttrs = array(); $indicador_global->igl_uni_cod->ViewAttrs = array(); $indicador_global->igl_uni_cod->EditAttrs = array();

		// igl_nom
		$indicador_global->igl_nom->CellCssStyle = ""; $indicador_global->igl_nom->CellCssClass = "";
		$indicador_global->igl_nom->CellAttrs = array(); $indicador_global->igl_nom->ViewAttrs = array(); $indicador_global->igl_nom->EditAttrs = array();

		// igl_des
		$indicador_global->igl_des->CellCssStyle = ""; $indicador_global->igl_des->CellCssClass = "";
		$indicador_global->igl_des->CellAttrs = array(); $indicador_global->igl_des->ViewAttrs = array(); $indicador_global->igl_des->EditAttrs = array();

		// igl_def
		$indicador_global->igl_def->CellCssStyle = ""; $indicador_global->igl_def->CellCssClass = "";
		$indicador_global->igl_def->CellAttrs = array(); $indicador_global->igl_def->ViewAttrs = array(); $indicador_global->igl_def->EditAttrs = array();

		// igl_mca
		$indicador_global->igl_mca->CellCssStyle = ""; $indicador_global->igl_mca->CellCssClass = "";
		$indicador_global->igl_mca->CellAttrs = array(); $indicador_global->igl_mca->ViewAttrs = array(); $indicador_global->igl_mca->EditAttrs = array();

		// igl_mve
		$indicador_global->igl_mve->CellCssStyle = ""; $indicador_global->igl_mve->CellCssClass = "";
		$indicador_global->igl_mve->CellAttrs = array(); $indicador_global->igl_mve->ViewAttrs = array(); $indicador_global->igl_mve->EditAttrs = array();

		// igl_fue
		$indicador_global->igl_fue->CellCssStyle = ""; $indicador_global->igl_fue->CellCssClass = "";
		$indicador_global->igl_fue->CellAttrs = array(); $indicador_global->igl_fue->ViewAttrs = array(); $indicador_global->igl_fue->EditAttrs = array();

		// igl_tip
		$indicador_global->igl_tip->CellCssStyle = ""; $indicador_global->igl_tip->CellCssClass = "";
		$indicador_global->igl_tip->CellAttrs = array(); $indicador_global->igl_tip->ViewAttrs = array(); $indicador_global->igl_tip->EditAttrs = array();

		// igl_cal
		$indicador_global->igl_cal->CellCssStyle = ""; $indicador_global->igl_cal->CellCssClass = "";
		$indicador_global->igl_cal->CellAttrs = array(); $indicador_global->igl_cal->ViewAttrs = array(); $indicador_global->igl_cal->EditAttrs = array();

		// igl_ord
		$indicador_global->igl_ord->CellCssStyle = ""; $indicador_global->igl_ord->CellCssClass = "";
		$indicador_global->igl_ord->CellAttrs = array(); $indicador_global->igl_ord->ViewAttrs = array(); $indicador_global->igl_ord->EditAttrs = array();
		if ($indicador_global->RowType == EW_ROWTYPE_VIEW) { // View row

			// igl_cod
			$indicador_global->igl_cod->ViewValue = $indicador_global->igl_cod->CurrentValue;
			$indicador_global->igl_cod->CssStyle = "";
			$indicador_global->igl_cod->CssClass = "";
			$indicador_global->igl_cod->ViewCustomAttributes = "";

			// igl_uni_cod
			if (strval($indicador_global->igl_uni_cod->CurrentValue) <> "") {
				$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($indicador_global->igl_uni_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$indicador_global->igl_uni_cod->ViewValue = $rswrk->fields('uni_nom');
					$rswrk->Close();
				} else {
					$indicador_global->igl_uni_cod->ViewValue = $indicador_global->igl_uni_cod->CurrentValue;
				}
			} else {
				$indicador_global->igl_uni_cod->ViewValue = NULL;
			}
			$indicador_global->igl_uni_cod->CssStyle = "";
			$indicador_global->igl_uni_cod->CssClass = "";
			$indicador_global->igl_uni_cod->ViewCustomAttributes = "";

			// igl_nom
			$indicador_global->igl_nom->ViewValue = $indicador_global->igl_nom->CurrentValue;
			$indicador_global->igl_nom->CssStyle = "";
			$indicador_global->igl_nom->CssClass = "";
			$indicador_global->igl_nom->ViewCustomAttributes = "";

			// igl_des
			$indicador_global->igl_des->ViewValue = $indicador_global->igl_des->CurrentValue;
			$indicador_global->igl_des->CssStyle = "";
			$indicador_global->igl_des->CssClass = "";
			$indicador_global->igl_des->ViewCustomAttributes = "";

			// igl_def
			$indicador_global->igl_def->ViewValue = $indicador_global->igl_def->CurrentValue;
			$indicador_global->igl_def->CssStyle = "";
			$indicador_global->igl_def->CssClass = "";
			$indicador_global->igl_def->ViewCustomAttributes = "";

			// igl_mca
			$indicador_global->igl_mca->ViewValue = $indicador_global->igl_mca->CurrentValue;
			$indicador_global->igl_mca->CssStyle = "";
			$indicador_global->igl_mca->CssClass = "";
			$indicador_global->igl_mca->ViewCustomAttributes = "";

			// igl_mve
			$indicador_global->igl_mve->ViewValue = $indicador_global->igl_mve->CurrentValue;
			$indicador_global->igl_mve->CssStyle = "";
			$indicador_global->igl_mve->CssClass = "";
			$indicador_global->igl_mve->ViewCustomAttributes = "";

			// igl_fue
			$indicador_global->igl_fue->ViewValue = $indicador_global->igl_fue->CurrentValue;
			$indicador_global->igl_fue->CssStyle = "";
			$indicador_global->igl_fue->CssClass = "";
			$indicador_global->igl_fue->ViewCustomAttributes = "";

			// igl_tip
			if (strval($indicador_global->igl_tip->CurrentValue) <> "") {
				switch ($indicador_global->igl_tip->CurrentValue) {
					case "1":
						$indicador_global->igl_tip->ViewValue = "Acumulable";
						break;
					case "0":
						$indicador_global->igl_tip->ViewValue = "No acumulable";
						break;
					default:
						$indicador_global->igl_tip->ViewValue = $indicador_global->igl_tip->CurrentValue;
				}
			} else {
				$indicador_global->igl_tip->ViewValue = NULL;
			}
			$indicador_global->igl_tip->CssStyle = "";
			$indicador_global->igl_tip->CssClass = "";
			$indicador_global->igl_tip->ViewCustomAttributes = "";

			// igl_cal
			if (strval($indicador_global->igl_cal->CurrentValue) <> "") {
				switch ($indicador_global->igl_cal->CurrentValue) {
					case "MAX":
						$indicador_global->igl_cal->ViewValue = "Maximo";
						break;
					case "MIN":
						$indicador_global->igl_cal->ViewValue = "Minimo";
						break;
					case "AVG":
						$indicador_global->igl_cal->ViewValue = "Promedio";
						break;
					case "SUM":
						$indicador_global->igl_cal->ViewValue = "Suma";
						break;
					default:
						$indicador_global->igl_cal->ViewValue = $indicador_global->igl_cal->CurrentValue;
				}
			} else {
				$indicador_global->igl_cal->ViewValue = NULL;
			}
			$indicador_global->igl_cal->CssStyle = "";
			$indicador_global->igl_cal->CssClass = "";
			$indicador_global->igl_cal->ViewCustomAttributes = "";

			// igl_ord
			$indicador_global->igl_ord->ViewValue = $indicador_global->igl_ord->CurrentValue;
			$indicador_global->igl_ord->ViewValue = ew_FormatNumber($indicador_global->igl_ord->ViewValue, 0, -2, 0, -2);
			$indicador_global->igl_ord->CssStyle = "";
			$indicador_global->igl_ord->CssClass = "";
			$indicador_global->igl_ord->ViewCustomAttributes = "";

			// igl_cod
			$indicador_global->igl_cod->HrefValue = "";
			$indicador_global->igl_cod->TooltipValue = "";

			// igl_uni_cod
			$indicador_global->igl_uni_cod->HrefValue = "";
			$indicador_global->igl_uni_cod->TooltipValue = "";

			// igl_nom
			$indicador_global->igl_nom->HrefValue = "";
			$indicador_global->igl_nom->TooltipValue = "";

			// igl_des
			$indicador_global->igl_des->HrefValue = "";
			$indicador_global->igl_des->TooltipValue = "";

			// igl_def
			$indicador_global->igl_def->HrefValue = "";
			$indicador_global->igl_def->TooltipValue = "";

			// igl_mca
			$indicador_global->igl_mca->HrefValue = "";
			$indicador_global->igl_mca->TooltipValue = "";

			// igl_mve
			$indicador_global->igl_mve->HrefValue = "";
			$indicador_global->igl_mve->TooltipValue = "";

			// igl_fue
			$indicador_global->igl_fue->HrefValue = "";
			$indicador_global->igl_fue->TooltipValue = "";

			// igl_tip
			$indicador_global->igl_tip->HrefValue = "";
			$indicador_global->igl_tip->TooltipValue = "";

			// igl_cal
			$indicador_global->igl_cal->HrefValue = "";
			$indicador_global->igl_cal->TooltipValue = "";

			// igl_ord
			$indicador_global->igl_ord->HrefValue = "";
			$indicador_global->igl_ord->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($indicador_global->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$indicador_global->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $indicador_global;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $indicador_global->SelectRecordCount();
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
		if ($indicador_global->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($indicador_global, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($indicador_global->igl_cod);
				$ExportDoc->ExportCaption($indicador_global->igl_uni_cod);
				$ExportDoc->ExportCaption($indicador_global->igl_tip);
				$ExportDoc->ExportCaption($indicador_global->igl_cal);
				$ExportDoc->ExportCaption($indicador_global->igl_ord);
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
				$indicador_global->CssClass = "";
				$indicador_global->CssStyle = "";
				$indicador_global->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($indicador_global->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('igl_cod', $indicador_global->igl_cod->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
					$XmlDoc->AddField('igl_uni_cod', $indicador_global->igl_uni_cod->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
					$XmlDoc->AddField('igl_tip', $indicador_global->igl_tip->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
					$XmlDoc->AddField('igl_cal', $indicador_global->igl_cal->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
					$XmlDoc->AddField('igl_ord', $indicador_global->igl_ord->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($indicador_global->igl_cod);
					$ExportDoc->ExportField($indicador_global->igl_uni_cod);
					$ExportDoc->ExportField($indicador_global->igl_tip);
					$ExportDoc->ExportField($indicador_global->igl_cal);
					$ExportDoc->ExportField($indicador_global->igl_ord);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($indicador_global->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($indicador_global->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($indicador_global->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($indicador_global->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($indicador_global->ExportReturnUrl());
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
