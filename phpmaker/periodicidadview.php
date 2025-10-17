<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "periodicidadinfo.php" ?>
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
$periodicidad_view = new cperiodicidad_view();
$Page =& $periodicidad_view;

// Page init
$periodicidad_view->Page_Init();

// Page main
$periodicidad_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($periodicidad->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var periodicidad_view = new ew_Page("periodicidad_view");

// page properties
periodicidad_view.PageID = "view"; // page ID
periodicidad_view.FormID = "fperiodicidadview"; // form ID
var EW_PAGE_ID = periodicidad_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
periodicidad_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
periodicidad_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
periodicidad_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $periodicidad->TableCaption() ?>
<?php if ($periodicidad->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $periodicidad_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $periodicidad_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $periodicidad_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $periodicidad_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($periodicidad->Export == "") { ?>
<a href="<?php echo $periodicidad_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $periodicidad_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $periodicidad_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $periodicidad_view->CopyUrl ?>"><?php echo $Language->Phrase("ViewPageCopyLink") ?></a>&nbsp;
<a href="<?php echo $periodicidad_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$periodicidad_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($periodicidad->ipe_cod->Visible) { // ipe_cod ?>
	<tr<?php echo $periodicidad->ipe_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $periodicidad->ipe_cod->FldCaption() ?></td>
		<td<?php echo $periodicidad->ipe_cod->CellAttributes() ?>>
<div<?php echo $periodicidad->ipe_cod->ViewAttributes() ?>><?php echo $periodicidad->ipe_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($periodicidad->ipe_nom->Visible) { // ipe_nom ?>
	<tr<?php echo $periodicidad->ipe_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $periodicidad->ipe_nom->FldCaption() ?></td>
		<td<?php echo $periodicidad->ipe_nom->CellAttributes() ?>>
<div<?php echo $periodicidad->ipe_nom->ViewAttributes() ?>><?php echo $periodicidad->ipe_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($periodicidad->ipe_dias->Visible) { // ipe_dias ?>
	<tr<?php echo $periodicidad->ipe_dias->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $periodicidad->ipe_dias->FldCaption() ?></td>
		<td<?php echo $periodicidad->ipe_dias->CellAttributes() ?>>
<div<?php echo $periodicidad->ipe_dias->ViewAttributes() ?>><?php echo $periodicidad->ipe_dias->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($periodicidad->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$periodicidad_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cperiodicidad_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'periodicidad';

	// Page object name
	var $PageObjName = 'periodicidad_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $periodicidad;
		if ($periodicidad->UseTokenInUrl) $PageUrl .= "t=" . $periodicidad->TableVar . "&"; // Add page token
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
		global $objForm, $periodicidad;
		if ($periodicidad->UseTokenInUrl) {
			if ($objForm)
				return ($periodicidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($periodicidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cperiodicidad_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (periodicidad)
		$GLOBALS["periodicidad"] = new cperiodicidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'periodicidad', TRUE);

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
		global $periodicidad;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$periodicidad->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$periodicidad->Export = $_POST["exporttype"];
		} else {
			$periodicidad->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $periodicidad->Export; // Get export parameter, used in header
		$gsExportFile = $periodicidad->TableVar; // Get export file, used in header
		if (@$_GET["ipe_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["ipe_cod"]);
		}
		if ($periodicidad->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($periodicidad->Export == "word") {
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
		global $Language, $periodicidad;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["ipe_cod"] <> "") {
				$periodicidad->ipe_cod->setQueryStringValue($_GET["ipe_cod"]);
				$this->arRecKey["ipe_cod"] = $periodicidad->ipe_cod->QueryStringValue;
			} else {
				$sReturnUrl = "periodicidadlist.php"; // Return to list
			}

			// Get action
			$periodicidad->CurrentAction = "I"; // Display form
			switch ($periodicidad->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "periodicidadlist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($periodicidad->Export, array("html","word","excel","xml","csv","email"))) {
				if ($periodicidad->Export == "email" && $periodicidad->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$periodicidad->setExportReturnUrl($periodicidad->ViewUrl()); // Add key
				$this->ExportData();
				if ($periodicidad->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "periodicidadlist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$periodicidad->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $periodicidad;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$periodicidad->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$periodicidad->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $periodicidad->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$periodicidad->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$periodicidad->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$periodicidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $periodicidad;

		// Call Recordset Selecting event
		$periodicidad->Recordset_Selecting($periodicidad->CurrentFilter);

		// Load List page SQL
		$sSql = $periodicidad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$periodicidad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $periodicidad;
		$sFilter = $periodicidad->KeyFilter();

		// Call Row Selecting event
		$periodicidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$periodicidad->CurrentFilter = $sFilter;
		$sSql = $periodicidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$periodicidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $periodicidad;
		$periodicidad->ipe_cod->setDbValue($rs->fields('ipe_cod'));
		$periodicidad->ipe_nom->setDbValue($rs->fields('ipe_nom'));
		$periodicidad->ipe_dias->setDbValue($rs->fields('ipe_dias'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $periodicidad;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "ipe_cod=" . urlencode($periodicidad->ipe_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "ipe_cod=" . urlencode($periodicidad->ipe_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "ipe_cod=" . urlencode($periodicidad->ipe_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "ipe_cod=" . urlencode($periodicidad->ipe_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "ipe_cod=" . urlencode($periodicidad->ipe_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "ipe_cod=" . urlencode($periodicidad->ipe_cod->CurrentValue);
		$this->AddUrl = $periodicidad->AddUrl();
		$this->EditUrl = $periodicidad->EditUrl();
		$this->CopyUrl = $periodicidad->CopyUrl();
		$this->DeleteUrl = $periodicidad->DeleteUrl();
		$this->ListUrl = $periodicidad->ListUrl();

		// Call Row_Rendering event
		$periodicidad->Row_Rendering();

		// Common render codes for all row types
		// ipe_cod

		$periodicidad->ipe_cod->CellCssStyle = ""; $periodicidad->ipe_cod->CellCssClass = "";
		$periodicidad->ipe_cod->CellAttrs = array(); $periodicidad->ipe_cod->ViewAttrs = array(); $periodicidad->ipe_cod->EditAttrs = array();

		// ipe_nom
		$periodicidad->ipe_nom->CellCssStyle = ""; $periodicidad->ipe_nom->CellCssClass = "";
		$periodicidad->ipe_nom->CellAttrs = array(); $periodicidad->ipe_nom->ViewAttrs = array(); $periodicidad->ipe_nom->EditAttrs = array();

		// ipe_dias
		$periodicidad->ipe_dias->CellCssStyle = ""; $periodicidad->ipe_dias->CellCssClass = "";
		$periodicidad->ipe_dias->CellAttrs = array(); $periodicidad->ipe_dias->ViewAttrs = array(); $periodicidad->ipe_dias->EditAttrs = array();
		if ($periodicidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// ipe_cod
			$periodicidad->ipe_cod->ViewValue = $periodicidad->ipe_cod->CurrentValue;
			$periodicidad->ipe_cod->CssStyle = "";
			$periodicidad->ipe_cod->CssClass = "";
			$periodicidad->ipe_cod->ViewCustomAttributes = "";

			// ipe_nom
			$periodicidad->ipe_nom->ViewValue = $periodicidad->ipe_nom->CurrentValue;
			$periodicidad->ipe_nom->CssStyle = "";
			$periodicidad->ipe_nom->CssClass = "";
			$periodicidad->ipe_nom->ViewCustomAttributes = "";

			// ipe_dias
			$periodicidad->ipe_dias->ViewValue = $periodicidad->ipe_dias->CurrentValue;
			$periodicidad->ipe_dias->ViewValue = ew_FormatNumber($periodicidad->ipe_dias->ViewValue, 0, -2, -2, -2);
			$periodicidad->ipe_dias->CssStyle = "";
			$periodicidad->ipe_dias->CssClass = "";
			$periodicidad->ipe_dias->ViewCustomAttributes = "";

			// ipe_cod
			$periodicidad->ipe_cod->HrefValue = "";
			$periodicidad->ipe_cod->TooltipValue = "";

			// ipe_nom
			$periodicidad->ipe_nom->HrefValue = "";
			$periodicidad->ipe_nom->TooltipValue = "";

			// ipe_dias
			$periodicidad->ipe_dias->HrefValue = "";
			$periodicidad->ipe_dias->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($periodicidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$periodicidad->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $periodicidad;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $periodicidad->SelectRecordCount();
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
		if ($periodicidad->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($periodicidad, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($periodicidad->ipe_cod);
				$ExportDoc->ExportCaption($periodicidad->ipe_nom);
				$ExportDoc->ExportCaption($periodicidad->ipe_dias);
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
				$periodicidad->CssClass = "";
				$periodicidad->CssStyle = "";
				$periodicidad->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($periodicidad->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('ipe_cod', $periodicidad->ipe_cod->ExportValue($periodicidad->Export, $periodicidad->ExportOriginalValue));
					$XmlDoc->AddField('ipe_nom', $periodicidad->ipe_nom->ExportValue($periodicidad->Export, $periodicidad->ExportOriginalValue));
					$XmlDoc->AddField('ipe_dias', $periodicidad->ipe_dias->ExportValue($periodicidad->Export, $periodicidad->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($periodicidad->ipe_cod);
					$ExportDoc->ExportField($periodicidad->ipe_nom);
					$ExportDoc->ExportField($periodicidad->ipe_dias);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($periodicidad->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($periodicidad->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($periodicidad->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($periodicidad->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($periodicidad->ExportReturnUrl());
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
