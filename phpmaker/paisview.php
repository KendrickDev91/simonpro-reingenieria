<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "paisinfo.php" ?>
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
$pais_view = new cpais_view();
$Page =& $pais_view;

// Page init
$pais_view->Page_Init();

// Page main
$pais_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($pais->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var pais_view = new ew_Page("pais_view");

// page properties
pais_view.PageID = "view"; // page ID
pais_view.FormID = "fpaisview"; // form ID
var EW_PAGE_ID = pais_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
pais_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
pais_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
pais_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $pais->TableCaption() ?>
<?php if ($pais->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $pais_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $pais_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $pais_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $pais_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($pais->Export == "") { ?>
<a href="<?php echo $pais_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $pais_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $pais_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $pais_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$pais_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($pais->pai_cod->Visible) { // pai_cod ?>
	<tr<?php echo $pais->pai_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $pais->pai_cod->FldCaption() ?></td>
		<td<?php echo $pais->pai_cod->CellAttributes() ?>>
<div<?php echo $pais->pai_cod->ViewAttributes() ?>><?php echo $pais->pai_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($pais->pai_nom->Visible) { // pai_nom ?>
	<tr<?php echo $pais->pai_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $pais->pai_nom->FldCaption() ?></td>
		<td<?php echo $pais->pai_nom->CellAttributes() ?>>
<div<?php echo $pais->pai_nom->ViewAttributes() ?>><?php echo $pais->pai_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($pais->pai_abr->Visible) { // pai_abr ?>
	<tr<?php echo $pais->pai_abr->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $pais->pai_abr->FldCaption() ?></td>
		<td<?php echo $pais->pai_abr->CellAttributes() ?>>
<div<?php echo $pais->pai_abr->ViewAttributes() ?>><?php echo $pais->pai_abr->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($pais->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$pais_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cpais_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'pais';

	// Page object name
	var $PageObjName = 'pais_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $pais;
		if ($pais->UseTokenInUrl) $PageUrl .= "t=" . $pais->TableVar . "&"; // Add page token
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
		global $objForm, $pais;
		if ($pais->UseTokenInUrl) {
			if ($objForm)
				return ($pais->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($pais->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cpais_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (pais)
		$GLOBALS["pais"] = new cpais();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'pais', TRUE);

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
		global $pais;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$pais->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$pais->Export = $_POST["exporttype"];
		} else {
			$pais->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $pais->Export; // Get export parameter, used in header
		$gsExportFile = $pais->TableVar; // Get export file, used in header
		if (@$_GET["pai_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["pai_cod"]);
		}
		if ($pais->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($pais->Export == "word") {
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
		global $Language, $pais;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["pai_cod"] <> "") {
				$pais->pai_cod->setQueryStringValue($_GET["pai_cod"]);
				$this->arRecKey["pai_cod"] = $pais->pai_cod->QueryStringValue;
			} else {
				$sReturnUrl = "paislist.php"; // Return to list
			}

			// Get action
			$pais->CurrentAction = "I"; // Display form
			switch ($pais->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "paislist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($pais->Export, array("html","word","excel","xml","csv","email"))) {
				if ($pais->Export == "email" && $pais->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$pais->setExportReturnUrl($pais->ViewUrl()); // Add key
				$this->ExportData();
				if ($pais->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "paislist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$pais->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $pais;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$pais->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$pais->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $pais->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$pais->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$pais->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$pais->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $pais;

		// Call Recordset Selecting event
		$pais->Recordset_Selecting($pais->CurrentFilter);

		// Load List page SQL
		$sSql = $pais->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$pais->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $pais;
		$sFilter = $pais->KeyFilter();

		// Call Row Selecting event
		$pais->Row_Selecting($sFilter);

		// Load SQL based on filter
		$pais->CurrentFilter = $sFilter;
		$sSql = $pais->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$pais->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $pais;
		$pais->pai_cod->setDbValue($rs->fields('pai_cod'));
		$pais->pai_nom->setDbValue($rs->fields('pai_nom'));
		$pais->pai_abr->setDbValue($rs->fields('pai_abr'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $pais;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "pai_cod=" . urlencode($pais->pai_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "pai_cod=" . urlencode($pais->pai_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "pai_cod=" . urlencode($pais->pai_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "pai_cod=" . urlencode($pais->pai_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "pai_cod=" . urlencode($pais->pai_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "pai_cod=" . urlencode($pais->pai_cod->CurrentValue);
		$this->AddUrl = $pais->AddUrl();
		$this->EditUrl = $pais->EditUrl();
		$this->CopyUrl = $pais->CopyUrl();
		$this->DeleteUrl = $pais->DeleteUrl();
		$this->ListUrl = $pais->ListUrl();

		// Call Row_Rendering event
		$pais->Row_Rendering();

		// Common render codes for all row types
		// pai_cod

		$pais->pai_cod->CellCssStyle = ""; $pais->pai_cod->CellCssClass = "";
		$pais->pai_cod->CellAttrs = array(); $pais->pai_cod->ViewAttrs = array(); $pais->pai_cod->EditAttrs = array();

		// pai_nom
		$pais->pai_nom->CellCssStyle = ""; $pais->pai_nom->CellCssClass = "";
		$pais->pai_nom->CellAttrs = array(); $pais->pai_nom->ViewAttrs = array(); $pais->pai_nom->EditAttrs = array();

		// pai_abr
		$pais->pai_abr->CellCssStyle = ""; $pais->pai_abr->CellCssClass = "";
		$pais->pai_abr->CellAttrs = array(); $pais->pai_abr->ViewAttrs = array(); $pais->pai_abr->EditAttrs = array();
		if ($pais->RowType == EW_ROWTYPE_VIEW) { // View row

			// pai_cod
			$pais->pai_cod->ViewValue = $pais->pai_cod->CurrentValue;
			$pais->pai_cod->CssStyle = "";
			$pais->pai_cod->CssClass = "";
			$pais->pai_cod->ViewCustomAttributes = "";

			// pai_nom
			$pais->pai_nom->ViewValue = $pais->pai_nom->CurrentValue;
			$pais->pai_nom->CssStyle = "";
			$pais->pai_nom->CssClass = "";
			$pais->pai_nom->ViewCustomAttributes = "";

			// pai_abr
			$pais->pai_abr->ViewValue = $pais->pai_abr->CurrentValue;
			$pais->pai_abr->CssStyle = "";
			$pais->pai_abr->CssClass = "";
			$pais->pai_abr->ViewCustomAttributes = "";

			// pai_cod
			$pais->pai_cod->HrefValue = "";
			$pais->pai_cod->TooltipValue = "";

			// pai_nom
			$pais->pai_nom->HrefValue = "";
			$pais->pai_nom->TooltipValue = "";

			// pai_abr
			$pais->pai_abr->HrefValue = "";
			$pais->pai_abr->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($pais->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$pais->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $pais;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $pais->SelectRecordCount();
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
		if ($pais->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($pais, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($pais->pai_cod);
				$ExportDoc->ExportCaption($pais->pai_nom);
				$ExportDoc->ExportCaption($pais->pai_abr);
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
				$pais->CssClass = "";
				$pais->CssStyle = "";
				$pais->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($pais->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('pai_cod', $pais->pai_cod->ExportValue($pais->Export, $pais->ExportOriginalValue));
					$XmlDoc->AddField('pai_nom', $pais->pai_nom->ExportValue($pais->Export, $pais->ExportOriginalValue));
					$XmlDoc->AddField('pai_abr', $pais->pai_abr->ExportValue($pais->Export, $pais->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($pais->pai_cod);
					$ExportDoc->ExportField($pais->pai_nom);
					$ExportDoc->ExportField($pais->pai_abr);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($pais->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($pais->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($pais->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($pais->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($pais->ExportReturnUrl());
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
