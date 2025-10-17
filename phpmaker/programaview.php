<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "programainfo.php" ?>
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
$programa_view = new cprograma_view();
$Page =& $programa_view;

// Page init
$programa_view->Page_Init();

// Page main
$programa_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($programa->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var programa_view = new ew_Page("programa_view");

// page properties
programa_view.PageID = "view"; // page ID
programa_view.FormID = "fprogramaview"; // form ID
var EW_PAGE_ID = programa_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
programa_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
programa_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
programa_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $programa->TableCaption() ?>
<?php if ($programa->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $programa_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $programa_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $programa_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $programa_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($programa->Export == "") { ?>
<a href="<?php echo $programa_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $programa_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $programa_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $programa_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$programa_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($programa->pgr_cod->Visible) { // pgr_cod ?>
	<tr<?php echo $programa->pgr_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $programa->pgr_cod->FldCaption() ?></td>
		<td<?php echo $programa->pgr_cod->CellAttributes() ?>>
<div<?php echo $programa->pgr_cod->ViewAttributes() ?>><?php echo $programa->pgr_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($programa->pgr_nom->Visible) { // pgr_nom ?>
	<tr<?php echo $programa->pgr_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $programa->pgr_nom->FldCaption() ?></td>
		<td<?php echo $programa->pgr_nom->CellAttributes() ?>>
<div<?php echo $programa->pgr_nom->ViewAttributes() ?>><?php echo $programa->pgr_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($programa->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$programa_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cprograma_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'programa';

	// Page object name
	var $PageObjName = 'programa_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $programa;
		if ($programa->UseTokenInUrl) $PageUrl .= "t=" . $programa->TableVar . "&"; // Add page token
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
		global $objForm, $programa;
		if ($programa->UseTokenInUrl) {
			if ($objForm)
				return ($programa->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($programa->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cprograma_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (programa)
		$GLOBALS["programa"] = new cprograma();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'programa', TRUE);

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
		global $programa;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$programa->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$programa->Export = $_POST["exporttype"];
		} else {
			$programa->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $programa->Export; // Get export parameter, used in header
		$gsExportFile = $programa->TableVar; // Get export file, used in header
		if (@$_GET["pgr_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["pgr_cod"]);
		}
		if ($programa->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($programa->Export == "word") {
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
		global $Language, $programa;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["pgr_cod"] <> "") {
				$programa->pgr_cod->setQueryStringValue($_GET["pgr_cod"]);
				$this->arRecKey["pgr_cod"] = $programa->pgr_cod->QueryStringValue;
			} else {
				$sReturnUrl = "programalist.php"; // Return to list
			}

			// Get action
			$programa->CurrentAction = "I"; // Display form
			switch ($programa->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "programalist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($programa->Export, array("html","word","excel","xml","csv","email"))) {
				if ($programa->Export == "email" && $programa->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$programa->setExportReturnUrl($programa->ViewUrl()); // Add key
				$this->ExportData();
				if ($programa->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "programalist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$programa->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $programa;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$programa->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$programa->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $programa->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$programa->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$programa->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$programa->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $programa;

		// Call Recordset Selecting event
		$programa->Recordset_Selecting($programa->CurrentFilter);

		// Load List page SQL
		$sSql = $programa->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$programa->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $programa;
		$sFilter = $programa->KeyFilter();

		// Call Row Selecting event
		$programa->Row_Selecting($sFilter);

		// Load SQL based on filter
		$programa->CurrentFilter = $sFilter;
		$sSql = $programa->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$programa->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $programa;
		$programa->pgr_cod->setDbValue($rs->fields('pgr_cod'));
		$programa->pgr_nom->setDbValue($rs->fields('pgr_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $programa;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "pgr_cod=" . urlencode($programa->pgr_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "pgr_cod=" . urlencode($programa->pgr_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "pgr_cod=" . urlencode($programa->pgr_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "pgr_cod=" . urlencode($programa->pgr_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "pgr_cod=" . urlencode($programa->pgr_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "pgr_cod=" . urlencode($programa->pgr_cod->CurrentValue);
		$this->AddUrl = $programa->AddUrl();
		$this->EditUrl = $programa->EditUrl();
		$this->CopyUrl = $programa->CopyUrl();
		$this->DeleteUrl = $programa->DeleteUrl();
		$this->ListUrl = $programa->ListUrl();

		// Call Row_Rendering event
		$programa->Row_Rendering();

		// Common render codes for all row types
		// pgr_cod

		$programa->pgr_cod->CellCssStyle = ""; $programa->pgr_cod->CellCssClass = "";
		$programa->pgr_cod->CellAttrs = array(); $programa->pgr_cod->ViewAttrs = array(); $programa->pgr_cod->EditAttrs = array();

		// pgr_nom
		$programa->pgr_nom->CellCssStyle = ""; $programa->pgr_nom->CellCssClass = "";
		$programa->pgr_nom->CellAttrs = array(); $programa->pgr_nom->ViewAttrs = array(); $programa->pgr_nom->EditAttrs = array();
		if ($programa->RowType == EW_ROWTYPE_VIEW) { // View row

			// pgr_cod
			$programa->pgr_cod->ViewValue = $programa->pgr_cod->CurrentValue;
			$programa->pgr_cod->CssStyle = "";
			$programa->pgr_cod->CssClass = "";
			$programa->pgr_cod->ViewCustomAttributes = "";

			// pgr_nom
			$programa->pgr_nom->ViewValue = $programa->pgr_nom->CurrentValue;
			$programa->pgr_nom->CssStyle = "";
			$programa->pgr_nom->CssClass = "";
			$programa->pgr_nom->ViewCustomAttributes = "";

			// pgr_cod
			$programa->pgr_cod->HrefValue = "";
			$programa->pgr_cod->TooltipValue = "";

			// pgr_nom
			$programa->pgr_nom->HrefValue = "";
			$programa->pgr_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($programa->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$programa->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $programa;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $programa->SelectRecordCount();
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
		if ($programa->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($programa, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($programa->pgr_cod);
				$ExportDoc->ExportCaption($programa->pgr_nom);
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
				$programa->CssClass = "";
				$programa->CssStyle = "";
				$programa->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($programa->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('pgr_cod', $programa->pgr_cod->ExportValue($programa->Export, $programa->ExportOriginalValue));
					$XmlDoc->AddField('pgr_nom', $programa->pgr_nom->ExportValue($programa->Export, $programa->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($programa->pgr_cod);
					$ExportDoc->ExportField($programa->pgr_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($programa->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($programa->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($programa->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($programa->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($programa->ExportReturnUrl());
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
