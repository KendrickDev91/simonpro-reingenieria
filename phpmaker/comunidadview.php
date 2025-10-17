<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "comunidadinfo.php" ?>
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
$comunidad_view = new ccomunidad_view();
$Page =& $comunidad_view;

// Page init
$comunidad_view->Page_Init();

// Page main
$comunidad_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($comunidad->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var comunidad_view = new ew_Page("comunidad_view");

// page properties
comunidad_view.PageID = "view"; // page ID
comunidad_view.FormID = "fcomunidadview"; // form ID
var EW_PAGE_ID = comunidad_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
comunidad_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
comunidad_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
comunidad_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $comunidad->TableCaption() ?>
<?php if ($comunidad->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $comunidad_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $comunidad_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $comunidad_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $comunidad_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($comunidad->Export == "") { ?>
<a href="<?php echo $comunidad_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $comunidad_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $comunidad_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $comunidad_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$comunidad_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($comunidad->com_dep_cod->Visible) { // com_dep_cod ?>
	<tr<?php echo $comunidad->com_dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_dep_cod->FldCaption() ?></td>
		<td<?php echo $comunidad->com_dep_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_dep_cod->ViewAttributes() ?>><?php echo $comunidad->com_dep_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_prv_cod->Visible) { // com_prv_cod ?>
	<tr<?php echo $comunidad->com_prv_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_prv_cod->FldCaption() ?></td>
		<td<?php echo $comunidad->com_prv_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_prv_cod->ViewAttributes() ?>><?php echo $comunidad->com_prv_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_mun_cod->Visible) { // com_mun_cod ?>
	<tr<?php echo $comunidad->com_mun_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_mun_cod->FldCaption() ?></td>
		<td<?php echo $comunidad->com_mun_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_mun_cod->ViewAttributes() ?>><?php echo $comunidad->com_mun_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_cor->Visible) { // com_cor ?>
	<tr<?php echo $comunidad->com_cor->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_cor->FldCaption() ?></td>
		<td<?php echo $comunidad->com_cor->CellAttributes() ?>>
<div<?php echo $comunidad->com_cor->ViewAttributes() ?>><?php echo $comunidad->com_cor->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_cod->Visible) { // com_cod ?>
	<tr<?php echo $comunidad->com_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_cod->FldCaption() ?></td>
		<td<?php echo $comunidad->com_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_cod->ViewAttributes() ?>><?php echo $comunidad->com_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_nom->Visible) { // com_nom ?>
	<tr<?php echo $comunidad->com_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_nom->FldCaption() ?></td>
		<td<?php echo $comunidad->com_nom->CellAttributes() ?>>
<div<?php echo $comunidad->com_nom->ViewAttributes() ?>><?php echo $comunidad->com_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_clo->Visible) { // com_clo ?>
	<tr<?php echo $comunidad->com_clo->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_clo->FldCaption() ?></td>
		<td<?php echo $comunidad->com_clo->CellAttributes() ?>>
<div<?php echo $comunidad->com_clo->ViewAttributes() ?>><?php echo $comunidad->com_clo->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_pob->Visible) { // com_pob ?>
	<tr<?php echo $comunidad->com_pob->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_pob->FldCaption() ?></td>
		<td<?php echo $comunidad->com_pob->CellAttributes() ?>>
<div<?php echo $comunidad->com_pob->ViewAttributes() ?>><?php echo $comunidad->com_pob->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_hom->Visible) { // com_hom ?>
	<tr<?php echo $comunidad->com_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_hom->FldCaption() ?></td>
		<td<?php echo $comunidad->com_hom->CellAttributes() ?>>
<div<?php echo $comunidad->com_hom->ViewAttributes() ?>><?php echo $comunidad->com_hom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_muj->Visible) { // com_muj ?>
	<tr<?php echo $comunidad->com_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_muj->FldCaption() ?></td>
		<td<?php echo $comunidad->com_muj->CellAttributes() ?>>
<div<?php echo $comunidad->com_muj->ViewAttributes() ?>><?php echo $comunidad->com_muj->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($comunidad->com_viv->Visible) { // com_viv ?>
	<tr<?php echo $comunidad->com_viv->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $comunidad->com_viv->FldCaption() ?></td>
		<td<?php echo $comunidad->com_viv->CellAttributes() ?>>
<div<?php echo $comunidad->com_viv->ViewAttributes() ?>><?php echo $comunidad->com_viv->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($comunidad->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$comunidad_view->Page_Terminate();
?>
<?php

//
// Page class
//
class ccomunidad_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'comunidad';

	// Page object name
	var $PageObjName = 'comunidad_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $comunidad;
		if ($comunidad->UseTokenInUrl) $PageUrl .= "t=" . $comunidad->TableVar . "&"; // Add page token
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
		global $objForm, $comunidad;
		if ($comunidad->UseTokenInUrl) {
			if ($objForm)
				return ($comunidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($comunidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccomunidad_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (comunidad)
		$GLOBALS["comunidad"] = new ccomunidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'comunidad', TRUE);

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
		global $comunidad;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$comunidad->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$comunidad->Export = $_POST["exporttype"];
		} else {
			$comunidad->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $comunidad->Export; // Get export parameter, used in header
		$gsExportFile = $comunidad->TableVar; // Get export file, used in header
		if (@$_GET["com_dep_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["com_dep_cod"]);
		}
		if (@$_GET["com_prv_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["com_prv_cod"]);
		}
		if (@$_GET["com_mun_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["com_mun_cod"]);
		}
		if (@$_GET["com_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["com_cod"]);
		}
		if ($comunidad->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($comunidad->Export == "word") {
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
		global $Language, $comunidad;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["com_dep_cod"] <> "") {
				$comunidad->com_dep_cod->setQueryStringValue($_GET["com_dep_cod"]);
				$this->arRecKey["com_dep_cod"] = $comunidad->com_dep_cod->QueryStringValue;
			} else {
				$sReturnUrl = "comunidadlist.php"; // Return to list
			}
			if (@$_GET["com_prv_cod"] <> "") {
				$comunidad->com_prv_cod->setQueryStringValue($_GET["com_prv_cod"]);
				$this->arRecKey["com_prv_cod"] = $comunidad->com_prv_cod->QueryStringValue;
			} else {
				$sReturnUrl = "comunidadlist.php"; // Return to list
			}
			if (@$_GET["com_mun_cod"] <> "") {
				$comunidad->com_mun_cod->setQueryStringValue($_GET["com_mun_cod"]);
				$this->arRecKey["com_mun_cod"] = $comunidad->com_mun_cod->QueryStringValue;
			} else {
				$sReturnUrl = "comunidadlist.php"; // Return to list
			}
			if (@$_GET["com_cod"] <> "") {
				$comunidad->com_cod->setQueryStringValue($_GET["com_cod"]);
				$this->arRecKey["com_cod"] = $comunidad->com_cod->QueryStringValue;
			} else {
				$sReturnUrl = "comunidadlist.php"; // Return to list
			}

			// Get action
			$comunidad->CurrentAction = "I"; // Display form
			switch ($comunidad->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "comunidadlist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($comunidad->Export, array("html","word","excel","xml","csv","email"))) {
				if ($comunidad->Export == "email" && $comunidad->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$comunidad->setExportReturnUrl($comunidad->ViewUrl()); // Add key
				$this->ExportData();
				if ($comunidad->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "comunidadlist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$comunidad->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $comunidad;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$comunidad->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$comunidad->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $comunidad->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$comunidad->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$comunidad->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$comunidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $comunidad;

		// Call Recordset Selecting event
		$comunidad->Recordset_Selecting($comunidad->CurrentFilter);

		// Load List page SQL
		$sSql = $comunidad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$comunidad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $comunidad;
		$sFilter = $comunidad->KeyFilter();

		// Call Row Selecting event
		$comunidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$comunidad->CurrentFilter = $sFilter;
		$sSql = $comunidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$comunidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $comunidad;
		$comunidad->com_dep_cod->setDbValue($rs->fields('com_dep_cod'));
		$comunidad->com_prv_cod->setDbValue($rs->fields('com_prv_cod'));
		$comunidad->com_mun_cod->setDbValue($rs->fields('com_mun_cod'));
		$comunidad->com_cor->setDbValue($rs->fields('com_cor'));
		$comunidad->com_cod->setDbValue($rs->fields('com_cod'));
		$comunidad->com_nom->setDbValue($rs->fields('com_nom'));
		$comunidad->com_clo->setDbValue($rs->fields('com_clo'));
		$comunidad->com_pob->setDbValue($rs->fields('com_pob'));
		$comunidad->com_hom->setDbValue($rs->fields('com_hom'));
		$comunidad->com_muj->setDbValue($rs->fields('com_muj'));
		$comunidad->com_viv->setDbValue($rs->fields('com_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $comunidad;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "com_dep_cod=" . urlencode($comunidad->com_dep_cod->CurrentValue) . "&com_prv_cod=" . urlencode($comunidad->com_prv_cod->CurrentValue) . "&com_mun_cod=" . urlencode($comunidad->com_mun_cod->CurrentValue) . "&com_cod=" . urlencode($comunidad->com_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "com_dep_cod=" . urlencode($comunidad->com_dep_cod->CurrentValue) . "&com_prv_cod=" . urlencode($comunidad->com_prv_cod->CurrentValue) . "&com_mun_cod=" . urlencode($comunidad->com_mun_cod->CurrentValue) . "&com_cod=" . urlencode($comunidad->com_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "com_dep_cod=" . urlencode($comunidad->com_dep_cod->CurrentValue) . "&com_prv_cod=" . urlencode($comunidad->com_prv_cod->CurrentValue) . "&com_mun_cod=" . urlencode($comunidad->com_mun_cod->CurrentValue) . "&com_cod=" . urlencode($comunidad->com_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "com_dep_cod=" . urlencode($comunidad->com_dep_cod->CurrentValue) . "&com_prv_cod=" . urlencode($comunidad->com_prv_cod->CurrentValue) . "&com_mun_cod=" . urlencode($comunidad->com_mun_cod->CurrentValue) . "&com_cod=" . urlencode($comunidad->com_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "com_dep_cod=" . urlencode($comunidad->com_dep_cod->CurrentValue) . "&com_prv_cod=" . urlencode($comunidad->com_prv_cod->CurrentValue) . "&com_mun_cod=" . urlencode($comunidad->com_mun_cod->CurrentValue) . "&com_cod=" . urlencode($comunidad->com_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "com_dep_cod=" . urlencode($comunidad->com_dep_cod->CurrentValue) . "&com_prv_cod=" . urlencode($comunidad->com_prv_cod->CurrentValue) . "&com_mun_cod=" . urlencode($comunidad->com_mun_cod->CurrentValue) . "&com_cod=" . urlencode($comunidad->com_cod->CurrentValue);
		$this->AddUrl = $comunidad->AddUrl();
		$this->EditUrl = $comunidad->EditUrl();
		$this->CopyUrl = $comunidad->CopyUrl();
		$this->DeleteUrl = $comunidad->DeleteUrl();
		$this->ListUrl = $comunidad->ListUrl();

		// Call Row_Rendering event
		$comunidad->Row_Rendering();

		// Common render codes for all row types
		// com_dep_cod

		$comunidad->com_dep_cod->CellCssStyle = ""; $comunidad->com_dep_cod->CellCssClass = "";
		$comunidad->com_dep_cod->CellAttrs = array(); $comunidad->com_dep_cod->ViewAttrs = array(); $comunidad->com_dep_cod->EditAttrs = array();

		// com_prv_cod
		$comunidad->com_prv_cod->CellCssStyle = ""; $comunidad->com_prv_cod->CellCssClass = "";
		$comunidad->com_prv_cod->CellAttrs = array(); $comunidad->com_prv_cod->ViewAttrs = array(); $comunidad->com_prv_cod->EditAttrs = array();

		// com_mun_cod
		$comunidad->com_mun_cod->CellCssStyle = ""; $comunidad->com_mun_cod->CellCssClass = "";
		$comunidad->com_mun_cod->CellAttrs = array(); $comunidad->com_mun_cod->ViewAttrs = array(); $comunidad->com_mun_cod->EditAttrs = array();

		// com_cor
		$comunidad->com_cor->CellCssStyle = ""; $comunidad->com_cor->CellCssClass = "";
		$comunidad->com_cor->CellAttrs = array(); $comunidad->com_cor->ViewAttrs = array(); $comunidad->com_cor->EditAttrs = array();

		// com_cod
		$comunidad->com_cod->CellCssStyle = ""; $comunidad->com_cod->CellCssClass = "";
		$comunidad->com_cod->CellAttrs = array(); $comunidad->com_cod->ViewAttrs = array(); $comunidad->com_cod->EditAttrs = array();

		// com_nom
		$comunidad->com_nom->CellCssStyle = ""; $comunidad->com_nom->CellCssClass = "";
		$comunidad->com_nom->CellAttrs = array(); $comunidad->com_nom->ViewAttrs = array(); $comunidad->com_nom->EditAttrs = array();

		// com_clo
		$comunidad->com_clo->CellCssStyle = ""; $comunidad->com_clo->CellCssClass = "";
		$comunidad->com_clo->CellAttrs = array(); $comunidad->com_clo->ViewAttrs = array(); $comunidad->com_clo->EditAttrs = array();

		// com_pob
		$comunidad->com_pob->CellCssStyle = ""; $comunidad->com_pob->CellCssClass = "";
		$comunidad->com_pob->CellAttrs = array(); $comunidad->com_pob->ViewAttrs = array(); $comunidad->com_pob->EditAttrs = array();

		// com_hom
		$comunidad->com_hom->CellCssStyle = ""; $comunidad->com_hom->CellCssClass = "";
		$comunidad->com_hom->CellAttrs = array(); $comunidad->com_hom->ViewAttrs = array(); $comunidad->com_hom->EditAttrs = array();

		// com_muj
		$comunidad->com_muj->CellCssStyle = ""; $comunidad->com_muj->CellCssClass = "";
		$comunidad->com_muj->CellAttrs = array(); $comunidad->com_muj->ViewAttrs = array(); $comunidad->com_muj->EditAttrs = array();

		// com_viv
		$comunidad->com_viv->CellCssStyle = ""; $comunidad->com_viv->CellCssClass = "";
		$comunidad->com_viv->CellAttrs = array(); $comunidad->com_viv->ViewAttrs = array(); $comunidad->com_viv->EditAttrs = array();
		if ($comunidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// com_dep_cod
			if (strval($comunidad->com_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($comunidad->com_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_dep_cod->ViewValue = $comunidad->com_dep_cod->CurrentValue;
				}
			} else {
				$comunidad->com_dep_cod->ViewValue = NULL;
			}
			$comunidad->com_dep_cod->CssStyle = "";
			$comunidad->com_dep_cod->CssClass = "";
			$comunidad->com_dep_cod->ViewCustomAttributes = "";

			// com_prv_cod
			if (strval($comunidad->com_prv_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($comunidad->com_prv_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_prv_cod->ViewValue = $rswrk->fields('prv_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_prv_cod->ViewValue = $comunidad->com_prv_cod->CurrentValue;
				}
			} else {
				$comunidad->com_prv_cod->ViewValue = NULL;
			}
			$comunidad->com_prv_cod->CssStyle = "";
			$comunidad->com_prv_cod->CssClass = "";
			$comunidad->com_prv_cod->ViewCustomAttributes = "";

			// com_mun_cod
			if (strval($comunidad->com_mun_cod->CurrentValue) <> "") {
				$sFilterWrk = "`mun_cod` = '" . ew_AdjustSql($comunidad->com_mun_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `mun_nom` FROM `municipio`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_mun_cod->ViewValue = $rswrk->fields('mun_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_mun_cod->ViewValue = $comunidad->com_mun_cod->CurrentValue;
				}
			} else {
				$comunidad->com_mun_cod->ViewValue = NULL;
			}
			$comunidad->com_mun_cod->CssStyle = "";
			$comunidad->com_mun_cod->CssClass = "";
			$comunidad->com_mun_cod->ViewCustomAttributes = "";

			// com_cor
			$comunidad->com_cor->ViewValue = $comunidad->com_cor->CurrentValue;
			$comunidad->com_cor->CssStyle = "";
			$comunidad->com_cor->CssClass = "";
			$comunidad->com_cor->ViewCustomAttributes = "";

			// com_cod
			$comunidad->com_cod->ViewValue = $comunidad->com_cod->CurrentValue;
			$comunidad->com_cod->CssStyle = "";
			$comunidad->com_cod->CssClass = "";
			$comunidad->com_cod->ViewCustomAttributes = "";

			// com_nom
			$comunidad->com_nom->ViewValue = $comunidad->com_nom->CurrentValue;
			$comunidad->com_nom->CssStyle = "";
			$comunidad->com_nom->CssClass = "";
			$comunidad->com_nom->ViewCustomAttributes = "";

			// com_clo
			$comunidad->com_clo->ViewValue = $comunidad->com_clo->CurrentValue;
			$comunidad->com_clo->CssStyle = "";
			$comunidad->com_clo->CssClass = "";
			$comunidad->com_clo->ViewCustomAttributes = "";

			// com_pob
			$comunidad->com_pob->ViewValue = $comunidad->com_pob->CurrentValue;
			$comunidad->com_pob->CssStyle = "";
			$comunidad->com_pob->CssClass = "";
			$comunidad->com_pob->ViewCustomAttributes = "";

			// com_hom
			$comunidad->com_hom->ViewValue = $comunidad->com_hom->CurrentValue;
			$comunidad->com_hom->CssStyle = "";
			$comunidad->com_hom->CssClass = "";
			$comunidad->com_hom->ViewCustomAttributes = "";

			// com_muj
			$comunidad->com_muj->ViewValue = $comunidad->com_muj->CurrentValue;
			$comunidad->com_muj->CssStyle = "";
			$comunidad->com_muj->CssClass = "";
			$comunidad->com_muj->ViewCustomAttributes = "";

			// com_viv
			$comunidad->com_viv->ViewValue = $comunidad->com_viv->CurrentValue;
			$comunidad->com_viv->CssStyle = "";
			$comunidad->com_viv->CssClass = "";
			$comunidad->com_viv->ViewCustomAttributes = "";

			// com_dep_cod
			$comunidad->com_dep_cod->HrefValue = "";
			$comunidad->com_dep_cod->TooltipValue = "";

			// com_prv_cod
			$comunidad->com_prv_cod->HrefValue = "";
			$comunidad->com_prv_cod->TooltipValue = "";

			// com_mun_cod
			$comunidad->com_mun_cod->HrefValue = "";
			$comunidad->com_mun_cod->TooltipValue = "";

			// com_cor
			$comunidad->com_cor->HrefValue = "";
			$comunidad->com_cor->TooltipValue = "";

			// com_cod
			$comunidad->com_cod->HrefValue = "";
			$comunidad->com_cod->TooltipValue = "";

			// com_nom
			$comunidad->com_nom->HrefValue = "";
			$comunidad->com_nom->TooltipValue = "";

			// com_clo
			$comunidad->com_clo->HrefValue = "";
			$comunidad->com_clo->TooltipValue = "";

			// com_pob
			$comunidad->com_pob->HrefValue = "";
			$comunidad->com_pob->TooltipValue = "";

			// com_hom
			$comunidad->com_hom->HrefValue = "";
			$comunidad->com_hom->TooltipValue = "";

			// com_muj
			$comunidad->com_muj->HrefValue = "";
			$comunidad->com_muj->TooltipValue = "";

			// com_viv
			$comunidad->com_viv->HrefValue = "";
			$comunidad->com_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($comunidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$comunidad->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $comunidad;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $comunidad->SelectRecordCount();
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
		if ($comunidad->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($comunidad, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($comunidad->com_dep_cod);
				$ExportDoc->ExportCaption($comunidad->com_prv_cod);
				$ExportDoc->ExportCaption($comunidad->com_mun_cod);
				$ExportDoc->ExportCaption($comunidad->com_cor);
				$ExportDoc->ExportCaption($comunidad->com_cod);
				$ExportDoc->ExportCaption($comunidad->com_nom);
				$ExportDoc->ExportCaption($comunidad->com_clo);
				$ExportDoc->ExportCaption($comunidad->com_pob);
				$ExportDoc->ExportCaption($comunidad->com_hom);
				$ExportDoc->ExportCaption($comunidad->com_muj);
				$ExportDoc->ExportCaption($comunidad->com_viv);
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
				$comunidad->CssClass = "";
				$comunidad->CssStyle = "";
				$comunidad->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($comunidad->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('com_dep_cod', $comunidad->com_dep_cod->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_prv_cod', $comunidad->com_prv_cod->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_mun_cod', $comunidad->com_mun_cod->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_cor', $comunidad->com_cor->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_cod', $comunidad->com_cod->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_nom', $comunidad->com_nom->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_clo', $comunidad->com_clo->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_pob', $comunidad->com_pob->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_hom', $comunidad->com_hom->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_muj', $comunidad->com_muj->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_viv', $comunidad->com_viv->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($comunidad->com_dep_cod);
					$ExportDoc->ExportField($comunidad->com_prv_cod);
					$ExportDoc->ExportField($comunidad->com_mun_cod);
					$ExportDoc->ExportField($comunidad->com_cor);
					$ExportDoc->ExportField($comunidad->com_cod);
					$ExportDoc->ExportField($comunidad->com_nom);
					$ExportDoc->ExportField($comunidad->com_clo);
					$ExportDoc->ExportField($comunidad->com_pob);
					$ExportDoc->ExportField($comunidad->com_hom);
					$ExportDoc->ExportField($comunidad->com_muj);
					$ExportDoc->ExportField($comunidad->com_viv);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($comunidad->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($comunidad->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($comunidad->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($comunidad->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($comunidad->ExportReturnUrl());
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
