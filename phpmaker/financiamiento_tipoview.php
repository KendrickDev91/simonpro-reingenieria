<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "financiamiento_tipoinfo.php" ?>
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
$financiamiento_tipo_view = new cfinanciamiento_tipo_view();
$Page =& $financiamiento_tipo_view;

// Page init
$financiamiento_tipo_view->Page_Init();

// Page main
$financiamiento_tipo_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($financiamiento_tipo->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var financiamiento_tipo_view = new ew_Page("financiamiento_tipo_view");

// page properties
financiamiento_tipo_view.PageID = "view"; // page ID
financiamiento_tipo_view.FormID = "ffinanciamiento_tipoview"; // form ID
var EW_PAGE_ID = financiamiento_tipo_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
financiamiento_tipo_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
financiamiento_tipo_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
financiamiento_tipo_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $financiamiento_tipo->TableCaption() ?>
<?php if ($financiamiento_tipo->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $financiamiento_tipo_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $financiamiento_tipo_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $financiamiento_tipo_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $financiamiento_tipo_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($financiamiento_tipo->Export == "") { ?>
<a href="<?php echo $financiamiento_tipo_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $financiamiento_tipo_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $financiamiento_tipo_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $financiamiento_tipo_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$financiamiento_tipo_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($financiamiento_tipo->fti_cod->Visible) { // fti_cod ?>
	<tr<?php echo $financiamiento_tipo->fti_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $financiamiento_tipo->fti_cod->FldCaption() ?></td>
		<td<?php echo $financiamiento_tipo->fti_cod->CellAttributes() ?>>
<div<?php echo $financiamiento_tipo->fti_cod->ViewAttributes() ?>><?php echo $financiamiento_tipo->fti_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($financiamiento_tipo->fti_nom->Visible) { // fti_nom ?>
	<tr<?php echo $financiamiento_tipo->fti_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $financiamiento_tipo->fti_nom->FldCaption() ?></td>
		<td<?php echo $financiamiento_tipo->fti_nom->CellAttributes() ?>>
<div<?php echo $financiamiento_tipo->fti_nom->ViewAttributes() ?>><?php echo $financiamiento_tipo->fti_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($financiamiento_tipo->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$financiamiento_tipo_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cfinanciamiento_tipo_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'financiamiento_tipo';

	// Page object name
	var $PageObjName = 'financiamiento_tipo_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $financiamiento_tipo;
		if ($financiamiento_tipo->UseTokenInUrl) $PageUrl .= "t=" . $financiamiento_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $financiamiento_tipo;
		if ($financiamiento_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($financiamiento_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($financiamiento_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cfinanciamiento_tipo_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (financiamiento_tipo)
		$GLOBALS["financiamiento_tipo"] = new cfinanciamiento_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'financiamiento_tipo', TRUE);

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
		global $financiamiento_tipo;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$financiamiento_tipo->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$financiamiento_tipo->Export = $_POST["exporttype"];
		} else {
			$financiamiento_tipo->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $financiamiento_tipo->Export; // Get export parameter, used in header
		$gsExportFile = $financiamiento_tipo->TableVar; // Get export file, used in header
		if (@$_GET["fti_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["fti_cod"]);
		}
		if ($financiamiento_tipo->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($financiamiento_tipo->Export == "word") {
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
		global $Language, $financiamiento_tipo;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["fti_cod"] <> "") {
				$financiamiento_tipo->fti_cod->setQueryStringValue($_GET["fti_cod"]);
				$this->arRecKey["fti_cod"] = $financiamiento_tipo->fti_cod->QueryStringValue;
			} else {
				$sReturnUrl = "financiamiento_tipolist.php"; // Return to list
			}

			// Get action
			$financiamiento_tipo->CurrentAction = "I"; // Display form
			switch ($financiamiento_tipo->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "financiamiento_tipolist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($financiamiento_tipo->Export, array("html","word","excel","xml","csv","email"))) {
				if ($financiamiento_tipo->Export == "email" && $financiamiento_tipo->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$financiamiento_tipo->setExportReturnUrl($financiamiento_tipo->ViewUrl()); // Add key
				$this->ExportData();
				if ($financiamiento_tipo->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "financiamiento_tipolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$financiamiento_tipo->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $financiamiento_tipo;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$financiamiento_tipo->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$financiamiento_tipo->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $financiamiento_tipo->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$financiamiento_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$financiamiento_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$financiamiento_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $financiamiento_tipo;

		// Call Recordset Selecting event
		$financiamiento_tipo->Recordset_Selecting($financiamiento_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $financiamiento_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$financiamiento_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $financiamiento_tipo;
		$sFilter = $financiamiento_tipo->KeyFilter();

		// Call Row Selecting event
		$financiamiento_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$financiamiento_tipo->CurrentFilter = $sFilter;
		$sSql = $financiamiento_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$financiamiento_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $financiamiento_tipo;
		$financiamiento_tipo->fti_cod->setDbValue($rs->fields('fti_cod'));
		$financiamiento_tipo->fti_nom->setDbValue($rs->fields('fti_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $financiamiento_tipo;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "fti_cod=" . urlencode($financiamiento_tipo->fti_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "fti_cod=" . urlencode($financiamiento_tipo->fti_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "fti_cod=" . urlencode($financiamiento_tipo->fti_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "fti_cod=" . urlencode($financiamiento_tipo->fti_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "fti_cod=" . urlencode($financiamiento_tipo->fti_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "fti_cod=" . urlencode($financiamiento_tipo->fti_cod->CurrentValue);
		$this->AddUrl = $financiamiento_tipo->AddUrl();
		$this->EditUrl = $financiamiento_tipo->EditUrl();
		$this->CopyUrl = $financiamiento_tipo->CopyUrl();
		$this->DeleteUrl = $financiamiento_tipo->DeleteUrl();
		$this->ListUrl = $financiamiento_tipo->ListUrl();

		// Call Row_Rendering event
		$financiamiento_tipo->Row_Rendering();

		// Common render codes for all row types
		// fti_cod

		$financiamiento_tipo->fti_cod->CellCssStyle = ""; $financiamiento_tipo->fti_cod->CellCssClass = "";
		$financiamiento_tipo->fti_cod->CellAttrs = array(); $financiamiento_tipo->fti_cod->ViewAttrs = array(); $financiamiento_tipo->fti_cod->EditAttrs = array();

		// fti_nom
		$financiamiento_tipo->fti_nom->CellCssStyle = ""; $financiamiento_tipo->fti_nom->CellCssClass = "";
		$financiamiento_tipo->fti_nom->CellAttrs = array(); $financiamiento_tipo->fti_nom->ViewAttrs = array(); $financiamiento_tipo->fti_nom->EditAttrs = array();
		if ($financiamiento_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// fti_cod
			$financiamiento_tipo->fti_cod->ViewValue = $financiamiento_tipo->fti_cod->CurrentValue;
			$financiamiento_tipo->fti_cod->CssStyle = "";
			$financiamiento_tipo->fti_cod->CssClass = "";
			$financiamiento_tipo->fti_cod->ViewCustomAttributes = "";

			// fti_nom
			$financiamiento_tipo->fti_nom->ViewValue = $financiamiento_tipo->fti_nom->CurrentValue;
			$financiamiento_tipo->fti_nom->CssStyle = "";
			$financiamiento_tipo->fti_nom->CssClass = "";
			$financiamiento_tipo->fti_nom->ViewCustomAttributes = "";

			// fti_cod
			$financiamiento_tipo->fti_cod->HrefValue = "";
			$financiamiento_tipo->fti_cod->TooltipValue = "";

			// fti_nom
			$financiamiento_tipo->fti_nom->HrefValue = "";
			$financiamiento_tipo->fti_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($financiamiento_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$financiamiento_tipo->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $financiamiento_tipo;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $financiamiento_tipo->SelectRecordCount();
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
		if ($financiamiento_tipo->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($financiamiento_tipo, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($financiamiento_tipo->fti_cod);
				$ExportDoc->ExportCaption($financiamiento_tipo->fti_nom);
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
				$financiamiento_tipo->CssClass = "";
				$financiamiento_tipo->CssStyle = "";
				$financiamiento_tipo->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($financiamiento_tipo->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('fti_cod', $financiamiento_tipo->fti_cod->ExportValue($financiamiento_tipo->Export, $financiamiento_tipo->ExportOriginalValue));
					$XmlDoc->AddField('fti_nom', $financiamiento_tipo->fti_nom->ExportValue($financiamiento_tipo->Export, $financiamiento_tipo->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($financiamiento_tipo->fti_cod);
					$ExportDoc->ExportField($financiamiento_tipo->fti_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($financiamiento_tipo->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($financiamiento_tipo->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($financiamiento_tipo->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($financiamiento_tipo->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($financiamiento_tipo->ExportReturnUrl());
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
