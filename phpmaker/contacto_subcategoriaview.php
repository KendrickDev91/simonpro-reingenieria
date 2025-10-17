<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_subcategoriainfo.php" ?>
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
$contacto_subcategoria_view = new ccontacto_subcategoria_view();
$Page =& $contacto_subcategoria_view;

// Page init
$contacto_subcategoria_view->Page_Init();

// Page main
$contacto_subcategoria_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($contacto_subcategoria->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_subcategoria_view = new ew_Page("contacto_subcategoria_view");

// page properties
contacto_subcategoria_view.PageID = "view"; // page ID
contacto_subcategoria_view.FormID = "fcontacto_subcategoriaview"; // form ID
var EW_PAGE_ID = contacto_subcategoria_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
contacto_subcategoria_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_subcategoria_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_subcategoria_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_subcategoria->TableCaption() ?>
<?php if ($contacto_subcategoria->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $contacto_subcategoria_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subcategoria_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subcategoria_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_subcategoria_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($contacto_subcategoria->Export == "") { ?>
<a href="<?php echo $contacto_subcategoria_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $contacto_subcategoria_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $contacto_subcategoria_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $contacto_subcategoria_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_subcategoria_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($contacto_subcategoria->csc_cca_cod->Visible) { // csc_cca_cod ?>
	<tr<?php echo $contacto_subcategoria->csc_cca_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subcategoria->csc_cca_cod->FldCaption() ?></td>
		<td<?php echo $contacto_subcategoria->csc_cca_cod->CellAttributes() ?>>
<div<?php echo $contacto_subcategoria->csc_cca_cod->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_cca_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($contacto_subcategoria->csc_cod->Visible) { // csc_cod ?>
	<tr<?php echo $contacto_subcategoria->csc_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subcategoria->csc_cod->FldCaption() ?></td>
		<td<?php echo $contacto_subcategoria->csc_cod->CellAttributes() ?>>
<div<?php echo $contacto_subcategoria->csc_cod->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($contacto_subcategoria->csc_nom->Visible) { // csc_nom ?>
	<tr<?php echo $contacto_subcategoria->csc_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subcategoria->csc_nom->FldCaption() ?></td>
		<td<?php echo $contacto_subcategoria->csc_nom->CellAttributes() ?>>
<div<?php echo $contacto_subcategoria->csc_nom->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($contacto_subcategoria->csc_des->Visible) { // csc_des ?>
	<tr<?php echo $contacto_subcategoria->csc_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_subcategoria->csc_des->FldCaption() ?></td>
		<td<?php echo $contacto_subcategoria->csc_des->CellAttributes() ?>>
<div<?php echo $contacto_subcategoria->csc_des->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_des->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($contacto_subcategoria->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$contacto_subcategoria_view->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_subcategoria_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'contacto_subcategoria';

	// Page object name
	var $PageObjName = 'contacto_subcategoria_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_subcategoria;
		if ($contacto_subcategoria->UseTokenInUrl) $PageUrl .= "t=" . $contacto_subcategoria->TableVar . "&"; // Add page token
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
		global $objForm, $contacto_subcategoria;
		if ($contacto_subcategoria->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_subcategoria->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_subcategoria->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_subcategoria_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_subcategoria)
		$GLOBALS["contacto_subcategoria"] = new ccontacto_subcategoria();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_subcategoria', TRUE);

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
		global $contacto_subcategoria;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$contacto_subcategoria->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$contacto_subcategoria->Export = $_POST["exporttype"];
		} else {
			$contacto_subcategoria->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $contacto_subcategoria->Export; // Get export parameter, used in header
		$gsExportFile = $contacto_subcategoria->TableVar; // Get export file, used in header
		if (@$_GET["csc_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["csc_cod"]);
		}
		if ($contacto_subcategoria->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($contacto_subcategoria->Export == "word") {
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
		global $Language, $contacto_subcategoria;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["csc_cod"] <> "") {
				$contacto_subcategoria->csc_cod->setQueryStringValue($_GET["csc_cod"]);
				$this->arRecKey["csc_cod"] = $contacto_subcategoria->csc_cod->QueryStringValue;
			} else {
				$sReturnUrl = "contacto_subcategorialist.php"; // Return to list
			}

			// Get action
			$contacto_subcategoria->CurrentAction = "I"; // Display form
			switch ($contacto_subcategoria->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "contacto_subcategorialist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($contacto_subcategoria->Export, array("html","word","excel","xml","csv","email"))) {
				if ($contacto_subcategoria->Export == "email" && $contacto_subcategoria->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$contacto_subcategoria->setExportReturnUrl($contacto_subcategoria->ViewUrl()); // Add key
				$this->ExportData();
				if ($contacto_subcategoria->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "contacto_subcategorialist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$contacto_subcategoria->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $contacto_subcategoria;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$contacto_subcategoria->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$contacto_subcategoria->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $contacto_subcategoria->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$contacto_subcategoria->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$contacto_subcategoria->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$contacto_subcategoria->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $contacto_subcategoria;

		// Call Recordset Selecting event
		$contacto_subcategoria->Recordset_Selecting($contacto_subcategoria->CurrentFilter);

		// Load List page SQL
		$sSql = $contacto_subcategoria->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$contacto_subcategoria->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_subcategoria;
		$sFilter = $contacto_subcategoria->KeyFilter();

		// Call Row Selecting event
		$contacto_subcategoria->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_subcategoria->CurrentFilter = $sFilter;
		$sSql = $contacto_subcategoria->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_subcategoria->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_subcategoria;
		$contacto_subcategoria->csc_cca_cod->setDbValue($rs->fields('csc_cca_cod'));
		$contacto_subcategoria->csc_cod->setDbValue($rs->fields('csc_cod'));
		$contacto_subcategoria->csc_nom->setDbValue($rs->fields('csc_nom'));
		$contacto_subcategoria->csc_des->setDbValue($rs->fields('csc_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_subcategoria;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "csc_cod=" . urlencode($contacto_subcategoria->csc_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "csc_cod=" . urlencode($contacto_subcategoria->csc_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "csc_cod=" . urlencode($contacto_subcategoria->csc_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "csc_cod=" . urlencode($contacto_subcategoria->csc_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "csc_cod=" . urlencode($contacto_subcategoria->csc_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "csc_cod=" . urlencode($contacto_subcategoria->csc_cod->CurrentValue);
		$this->AddUrl = $contacto_subcategoria->AddUrl();
		$this->EditUrl = $contacto_subcategoria->EditUrl();
		$this->CopyUrl = $contacto_subcategoria->CopyUrl();
		$this->DeleteUrl = $contacto_subcategoria->DeleteUrl();
		$this->ListUrl = $contacto_subcategoria->ListUrl();

		// Call Row_Rendering event
		$contacto_subcategoria->Row_Rendering();

		// Common render codes for all row types
		// csc_cca_cod

		$contacto_subcategoria->csc_cca_cod->CellCssStyle = ""; $contacto_subcategoria->csc_cca_cod->CellCssClass = "";
		$contacto_subcategoria->csc_cca_cod->CellAttrs = array(); $contacto_subcategoria->csc_cca_cod->ViewAttrs = array(); $contacto_subcategoria->csc_cca_cod->EditAttrs = array();

		// csc_cod
		$contacto_subcategoria->csc_cod->CellCssStyle = ""; $contacto_subcategoria->csc_cod->CellCssClass = "";
		$contacto_subcategoria->csc_cod->CellAttrs = array(); $contacto_subcategoria->csc_cod->ViewAttrs = array(); $contacto_subcategoria->csc_cod->EditAttrs = array();

		// csc_nom
		$contacto_subcategoria->csc_nom->CellCssStyle = ""; $contacto_subcategoria->csc_nom->CellCssClass = "";
		$contacto_subcategoria->csc_nom->CellAttrs = array(); $contacto_subcategoria->csc_nom->ViewAttrs = array(); $contacto_subcategoria->csc_nom->EditAttrs = array();

		// csc_des
		$contacto_subcategoria->csc_des->CellCssStyle = ""; $contacto_subcategoria->csc_des->CellCssClass = "";
		$contacto_subcategoria->csc_des->CellAttrs = array(); $contacto_subcategoria->csc_des->ViewAttrs = array(); $contacto_subcategoria->csc_des->EditAttrs = array();
		if ($contacto_subcategoria->RowType == EW_ROWTYPE_VIEW) { // View row

			// csc_cca_cod
			if (strval($contacto_subcategoria->csc_cca_cod->CurrentValue) <> "") {
				$sFilterWrk = "`cca_cod` = " . ew_AdjustSql($contacto_subcategoria->csc_cca_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `cca_nom` FROM `contacto_categoria`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$contacto_subcategoria->csc_cca_cod->ViewValue = $rswrk->fields('cca_nom');
					$rswrk->Close();
				} else {
					$contacto_subcategoria->csc_cca_cod->ViewValue = $contacto_subcategoria->csc_cca_cod->CurrentValue;
				}
			} else {
				$contacto_subcategoria->csc_cca_cod->ViewValue = NULL;
			}
			$contacto_subcategoria->csc_cca_cod->CssStyle = "";
			$contacto_subcategoria->csc_cca_cod->CssClass = "";
			$contacto_subcategoria->csc_cca_cod->ViewCustomAttributes = "";

			// csc_cod
			$contacto_subcategoria->csc_cod->ViewValue = $contacto_subcategoria->csc_cod->CurrentValue;
			$contacto_subcategoria->csc_cod->CssStyle = "";
			$contacto_subcategoria->csc_cod->CssClass = "";
			$contacto_subcategoria->csc_cod->ViewCustomAttributes = "";

			// csc_nom
			$contacto_subcategoria->csc_nom->ViewValue = $contacto_subcategoria->csc_nom->CurrentValue;
			$contacto_subcategoria->csc_nom->CssStyle = "";
			$contacto_subcategoria->csc_nom->CssClass = "";
			$contacto_subcategoria->csc_nom->ViewCustomAttributes = "";

			// csc_des
			$contacto_subcategoria->csc_des->ViewValue = $contacto_subcategoria->csc_des->CurrentValue;
			$contacto_subcategoria->csc_des->CssStyle = "";
			$contacto_subcategoria->csc_des->CssClass = "";
			$contacto_subcategoria->csc_des->ViewCustomAttributes = "";

			// csc_cca_cod
			$contacto_subcategoria->csc_cca_cod->HrefValue = "";
			$contacto_subcategoria->csc_cca_cod->TooltipValue = "";

			// csc_cod
			$contacto_subcategoria->csc_cod->HrefValue = "";
			$contacto_subcategoria->csc_cod->TooltipValue = "";

			// csc_nom
			$contacto_subcategoria->csc_nom->HrefValue = "";
			$contacto_subcategoria->csc_nom->TooltipValue = "";

			// csc_des
			$contacto_subcategoria->csc_des->HrefValue = "";
			$contacto_subcategoria->csc_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($contacto_subcategoria->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_subcategoria->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $contacto_subcategoria;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $contacto_subcategoria->SelectRecordCount();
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
		if ($contacto_subcategoria->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($contacto_subcategoria, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($contacto_subcategoria->csc_cca_cod);
				$ExportDoc->ExportCaption($contacto_subcategoria->csc_cod);
				$ExportDoc->ExportCaption($contacto_subcategoria->csc_nom);
				$ExportDoc->ExportCaption($contacto_subcategoria->csc_des);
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
				$contacto_subcategoria->CssClass = "";
				$contacto_subcategoria->CssStyle = "";
				$contacto_subcategoria->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($contacto_subcategoria->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('csc_cca_cod', $contacto_subcategoria->csc_cca_cod->ExportValue($contacto_subcategoria->Export, $contacto_subcategoria->ExportOriginalValue));
					$XmlDoc->AddField('csc_cod', $contacto_subcategoria->csc_cod->ExportValue($contacto_subcategoria->Export, $contacto_subcategoria->ExportOriginalValue));
					$XmlDoc->AddField('csc_nom', $contacto_subcategoria->csc_nom->ExportValue($contacto_subcategoria->Export, $contacto_subcategoria->ExportOriginalValue));
					$XmlDoc->AddField('csc_des', $contacto_subcategoria->csc_des->ExportValue($contacto_subcategoria->Export, $contacto_subcategoria->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($contacto_subcategoria->csc_cca_cod);
					$ExportDoc->ExportField($contacto_subcategoria->csc_cod);
					$ExportDoc->ExportField($contacto_subcategoria->csc_nom);
					$ExportDoc->ExportField($contacto_subcategoria->csc_des);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($contacto_subcategoria->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($contacto_subcategoria->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($contacto_subcategoria->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($contacto_subcategoria->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($contacto_subcategoria->ExportReturnUrl());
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
