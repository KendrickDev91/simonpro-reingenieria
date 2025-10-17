<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "listaactividadinfo.php" ?>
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
$listaactividad_view = new clistaactividad_view();
$Page =& $listaactividad_view;

// Page init
$listaactividad_view->Page_Init();

// Page main
$listaactividad_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($listaactividad->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var listaactividad_view = new ew_Page("listaactividad_view");

// page properties
listaactividad_view.PageID = "view"; // page ID
listaactividad_view.FormID = "flistaactividadview"; // form ID
var EW_PAGE_ID = listaactividad_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
listaactividad_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
listaactividad_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
listaactividad_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $listaactividad->TableCaption() ?>
<?php if ($listaactividad->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $listaactividad_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $listaactividad_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $listaactividad_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $listaactividad_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($listaactividad->Export == "") { ?>
<a href="<?php echo $listaactividad_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $listaactividad_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $listaactividad_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $listaactividad_view->CopyUrl ?>"><?php echo $Language->Phrase("ViewPageCopyLink") ?></a>&nbsp;
<a href="<?php echo $listaactividad_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$listaactividad_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($listaactividad->lac_cod->Visible) { // lac_cod ?>
	<tr<?php echo $listaactividad->lac_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $listaactividad->lac_cod->FldCaption() ?></td>
		<td<?php echo $listaactividad->lac_cod->CellAttributes() ?>>
<div<?php echo $listaactividad->lac_cod->ViewAttributes() ?>><?php echo $listaactividad->lac_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($listaactividad->lac_nom->Visible) { // lac_nom ?>
	<tr<?php echo $listaactividad->lac_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $listaactividad->lac_nom->FldCaption() ?></td>
		<td<?php echo $listaactividad->lac_nom->CellAttributes() ?>>
<div<?php echo $listaactividad->lac_nom->ViewAttributes() ?>><?php echo $listaactividad->lac_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($listaactividad->lac_des->Visible) { // lac_des ?>
	<tr<?php echo $listaactividad->lac_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $listaactividad->lac_des->FldCaption() ?></td>
		<td<?php echo $listaactividad->lac_des->CellAttributes() ?>>
<div<?php echo $listaactividad->lac_des->ViewAttributes() ?>><?php echo $listaactividad->lac_des->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($listaactividad->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$listaactividad_view->Page_Terminate();
?>
<?php

//
// Page class
//
class clistaactividad_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'listaactividad';

	// Page object name
	var $PageObjName = 'listaactividad_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $listaactividad;
		if ($listaactividad->UseTokenInUrl) $PageUrl .= "t=" . $listaactividad->TableVar . "&"; // Add page token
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
		global $objForm, $listaactividad;
		if ($listaactividad->UseTokenInUrl) {
			if ($objForm)
				return ($listaactividad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($listaactividad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function clistaactividad_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (listaactividad)
		$GLOBALS["listaactividad"] = new clistaactividad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'listaactividad', TRUE);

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
		global $listaactividad;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$listaactividad->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$listaactividad->Export = $_POST["exporttype"];
		} else {
			$listaactividad->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $listaactividad->Export; // Get export parameter, used in header
		$gsExportFile = $listaactividad->TableVar; // Get export file, used in header
		if (@$_GET["lac_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["lac_cod"]);
		}
		if ($listaactividad->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($listaactividad->Export == "word") {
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
		global $Language, $listaactividad;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["lac_cod"] <> "") {
				$listaactividad->lac_cod->setQueryStringValue($_GET["lac_cod"]);
				$this->arRecKey["lac_cod"] = $listaactividad->lac_cod->QueryStringValue;
			} else {
				$sReturnUrl = "listaactividadlist.php"; // Return to list
			}

			// Get action
			$listaactividad->CurrentAction = "I"; // Display form
			switch ($listaactividad->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "listaactividadlist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($listaactividad->Export, array("html","word","excel","xml","csv","email"))) {
				if ($listaactividad->Export == "email" && $listaactividad->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$listaactividad->setExportReturnUrl($listaactividad->ViewUrl()); // Add key
				$this->ExportData();
				if ($listaactividad->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "listaactividadlist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$listaactividad->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $listaactividad;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$listaactividad->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$listaactividad->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $listaactividad->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$listaactividad->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$listaactividad->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$listaactividad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $listaactividad;

		// Call Recordset Selecting event
		$listaactividad->Recordset_Selecting($listaactividad->CurrentFilter);

		// Load List page SQL
		$sSql = $listaactividad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$listaactividad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $listaactividad;
		$sFilter = $listaactividad->KeyFilter();

		// Call Row Selecting event
		$listaactividad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$listaactividad->CurrentFilter = $sFilter;
		$sSql = $listaactividad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$listaactividad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $listaactividad;
		$listaactividad->lac_cod->setDbValue($rs->fields('lac_cod'));
		$listaactividad->lac_nom->setDbValue($rs->fields('lac_nom'));
		$listaactividad->lac_des->setDbValue($rs->fields('lac_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $listaactividad;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "lac_cod=" . urlencode($listaactividad->lac_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "lac_cod=" . urlencode($listaactividad->lac_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "lac_cod=" . urlencode($listaactividad->lac_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "lac_cod=" . urlencode($listaactividad->lac_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "lac_cod=" . urlencode($listaactividad->lac_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "lac_cod=" . urlencode($listaactividad->lac_cod->CurrentValue);
		$this->AddUrl = $listaactividad->AddUrl();
		$this->EditUrl = $listaactividad->EditUrl();
		$this->CopyUrl = $listaactividad->CopyUrl();
		$this->DeleteUrl = $listaactividad->DeleteUrl();
		$this->ListUrl = $listaactividad->ListUrl();

		// Call Row_Rendering event
		$listaactividad->Row_Rendering();

		// Common render codes for all row types
		// lac_cod

		$listaactividad->lac_cod->CellCssStyle = ""; $listaactividad->lac_cod->CellCssClass = "";
		$listaactividad->lac_cod->CellAttrs = array(); $listaactividad->lac_cod->ViewAttrs = array(); $listaactividad->lac_cod->EditAttrs = array();

		// lac_nom
		$listaactividad->lac_nom->CellCssStyle = ""; $listaactividad->lac_nom->CellCssClass = "";
		$listaactividad->lac_nom->CellAttrs = array(); $listaactividad->lac_nom->ViewAttrs = array(); $listaactividad->lac_nom->EditAttrs = array();

		// lac_des
		$listaactividad->lac_des->CellCssStyle = ""; $listaactividad->lac_des->CellCssClass = "";
		$listaactividad->lac_des->CellAttrs = array(); $listaactividad->lac_des->ViewAttrs = array(); $listaactividad->lac_des->EditAttrs = array();
		if ($listaactividad->RowType == EW_ROWTYPE_VIEW) { // View row

			// lac_cod
			$listaactividad->lac_cod->ViewValue = $listaactividad->lac_cod->CurrentValue;
			$listaactividad->lac_cod->CssStyle = "";
			$listaactividad->lac_cod->CssClass = "";
			$listaactividad->lac_cod->ViewCustomAttributes = "";

			// lac_nom
			$listaactividad->lac_nom->ViewValue = $listaactividad->lac_nom->CurrentValue;
			$listaactividad->lac_nom->CssStyle = "";
			$listaactividad->lac_nom->CssClass = "";
			$listaactividad->lac_nom->ViewCustomAttributes = "";

			// lac_des
			$listaactividad->lac_des->ViewValue = $listaactividad->lac_des->CurrentValue;
			$listaactividad->lac_des->CssStyle = "";
			$listaactividad->lac_des->CssClass = "";
			$listaactividad->lac_des->ViewCustomAttributes = "";

			// lac_cod
			$listaactividad->lac_cod->HrefValue = "";
			$listaactividad->lac_cod->TooltipValue = "";

			// lac_nom
			$listaactividad->lac_nom->HrefValue = "";
			$listaactividad->lac_nom->TooltipValue = "";

			// lac_des
			$listaactividad->lac_des->HrefValue = "";
			$listaactividad->lac_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($listaactividad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$listaactividad->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $listaactividad;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $listaactividad->SelectRecordCount();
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
		if ($listaactividad->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($listaactividad, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($listaactividad->lac_cod);
				$ExportDoc->ExportCaption($listaactividad->lac_nom);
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
				$listaactividad->CssClass = "";
				$listaactividad->CssStyle = "";
				$listaactividad->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($listaactividad->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('lac_cod', $listaactividad->lac_cod->ExportValue($listaactividad->Export, $listaactividad->ExportOriginalValue));
					$XmlDoc->AddField('lac_nom', $listaactividad->lac_nom->ExportValue($listaactividad->Export, $listaactividad->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($listaactividad->lac_cod);
					$ExportDoc->ExportField($listaactividad->lac_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($listaactividad->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($listaactividad->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($listaactividad->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($listaactividad->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($listaactividad->ExportReturnUrl());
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
