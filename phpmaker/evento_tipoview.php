<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "evento_tipoinfo.php" ?>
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
$evento_tipo_view = new cevento_tipo_view();
$Page =& $evento_tipo_view;

// Page init
$evento_tipo_view->Page_Init();

// Page main
$evento_tipo_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($evento_tipo->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var evento_tipo_view = new ew_Page("evento_tipo_view");

// page properties
evento_tipo_view.PageID = "view"; // page ID
evento_tipo_view.FormID = "fevento_tipoview"; // form ID
var EW_PAGE_ID = evento_tipo_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
evento_tipo_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
evento_tipo_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
evento_tipo_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $evento_tipo->TableCaption() ?>
<?php if ($evento_tipo->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $evento_tipo_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $evento_tipo_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $evento_tipo_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $evento_tipo_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($evento_tipo->Export == "") { ?>
<a href="<?php echo $evento_tipo_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $evento_tipo_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $evento_tipo_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $evento_tipo_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$evento_tipo_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($evento_tipo->evt_cod->Visible) { // evt_cod ?>
	<tr<?php echo $evento_tipo->evt_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento_tipo->evt_cod->FldCaption() ?></td>
		<td<?php echo $evento_tipo->evt_cod->CellAttributes() ?>>
<div<?php echo $evento_tipo->evt_cod->ViewAttributes() ?>><?php echo $evento_tipo->evt_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento_tipo->evt_nom->Visible) { // evt_nom ?>
	<tr<?php echo $evento_tipo->evt_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento_tipo->evt_nom->FldCaption() ?></td>
		<td<?php echo $evento_tipo->evt_nom->CellAttributes() ?>>
<div<?php echo $evento_tipo->evt_nom->ViewAttributes() ?>><?php echo $evento_tipo->evt_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($evento_tipo->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$evento_tipo_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cevento_tipo_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'evento_tipo';

	// Page object name
	var $PageObjName = 'evento_tipo_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $evento_tipo;
		if ($evento_tipo->UseTokenInUrl) $PageUrl .= "t=" . $evento_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $evento_tipo;
		if ($evento_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($evento_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($evento_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cevento_tipo_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (evento_tipo)
		$GLOBALS["evento_tipo"] = new cevento_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'evento_tipo', TRUE);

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
		global $evento_tipo;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$evento_tipo->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$evento_tipo->Export = $_POST["exporttype"];
		} else {
			$evento_tipo->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $evento_tipo->Export; // Get export parameter, used in header
		$gsExportFile = $evento_tipo->TableVar; // Get export file, used in header
		if (@$_GET["evt_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["evt_cod"]);
		}
		if ($evento_tipo->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($evento_tipo->Export == "word") {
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
		global $Language, $evento_tipo;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["evt_cod"] <> "") {
				$evento_tipo->evt_cod->setQueryStringValue($_GET["evt_cod"]);
				$this->arRecKey["evt_cod"] = $evento_tipo->evt_cod->QueryStringValue;
			} else {
				$sReturnUrl = "evento_tipolist.php"; // Return to list
			}

			// Get action
			$evento_tipo->CurrentAction = "I"; // Display form
			switch ($evento_tipo->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "evento_tipolist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($evento_tipo->Export, array("html","word","excel","xml","csv","email"))) {
				if ($evento_tipo->Export == "email" && $evento_tipo->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$evento_tipo->setExportReturnUrl($evento_tipo->ViewUrl()); // Add key
				$this->ExportData();
				if ($evento_tipo->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "evento_tipolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$evento_tipo->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $evento_tipo;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$evento_tipo->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$evento_tipo->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $evento_tipo->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$evento_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$evento_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$evento_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $evento_tipo;

		// Call Recordset Selecting event
		$evento_tipo->Recordset_Selecting($evento_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $evento_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$evento_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $evento_tipo;
		$sFilter = $evento_tipo->KeyFilter();

		// Call Row Selecting event
		$evento_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$evento_tipo->CurrentFilter = $sFilter;
		$sSql = $evento_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$evento_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $evento_tipo;
		$evento_tipo->evt_cod->setDbValue($rs->fields('evt_cod'));
		$evento_tipo->evt_nom->setDbValue($rs->fields('evt_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $evento_tipo;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "evt_cod=" . urlencode($evento_tipo->evt_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "evt_cod=" . urlencode($evento_tipo->evt_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "evt_cod=" . urlencode($evento_tipo->evt_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "evt_cod=" . urlencode($evento_tipo->evt_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "evt_cod=" . urlencode($evento_tipo->evt_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "evt_cod=" . urlencode($evento_tipo->evt_cod->CurrentValue);
		$this->AddUrl = $evento_tipo->AddUrl();
		$this->EditUrl = $evento_tipo->EditUrl();
		$this->CopyUrl = $evento_tipo->CopyUrl();
		$this->DeleteUrl = $evento_tipo->DeleteUrl();
		$this->ListUrl = $evento_tipo->ListUrl();

		// Call Row_Rendering event
		$evento_tipo->Row_Rendering();

		// Common render codes for all row types
		// evt_cod

		$evento_tipo->evt_cod->CellCssStyle = ""; $evento_tipo->evt_cod->CellCssClass = "";
		$evento_tipo->evt_cod->CellAttrs = array(); $evento_tipo->evt_cod->ViewAttrs = array(); $evento_tipo->evt_cod->EditAttrs = array();

		// evt_nom
		$evento_tipo->evt_nom->CellCssStyle = ""; $evento_tipo->evt_nom->CellCssClass = "";
		$evento_tipo->evt_nom->CellAttrs = array(); $evento_tipo->evt_nom->ViewAttrs = array(); $evento_tipo->evt_nom->EditAttrs = array();
		if ($evento_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// evt_cod
			$evento_tipo->evt_cod->ViewValue = $evento_tipo->evt_cod->CurrentValue;
			$evento_tipo->evt_cod->CssStyle = "";
			$evento_tipo->evt_cod->CssClass = "";
			$evento_tipo->evt_cod->ViewCustomAttributes = "";

			// evt_nom
			$evento_tipo->evt_nom->ViewValue = $evento_tipo->evt_nom->CurrentValue;
			$evento_tipo->evt_nom->CssStyle = "";
			$evento_tipo->evt_nom->CssClass = "";
			$evento_tipo->evt_nom->ViewCustomAttributes = "";

			// evt_cod
			$evento_tipo->evt_cod->HrefValue = "";
			$evento_tipo->evt_cod->TooltipValue = "";

			// evt_nom
			$evento_tipo->evt_nom->HrefValue = "";
			$evento_tipo->evt_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($evento_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$evento_tipo->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $evento_tipo;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $evento_tipo->SelectRecordCount();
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
		if ($evento_tipo->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($evento_tipo, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($evento_tipo->evt_cod);
				$ExportDoc->ExportCaption($evento_tipo->evt_nom);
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
				$evento_tipo->CssClass = "";
				$evento_tipo->CssStyle = "";
				$evento_tipo->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($evento_tipo->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('evt_cod', $evento_tipo->evt_cod->ExportValue($evento_tipo->Export, $evento_tipo->ExportOriginalValue));
					$XmlDoc->AddField('evt_nom', $evento_tipo->evt_nom->ExportValue($evento_tipo->Export, $evento_tipo->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($evento_tipo->evt_cod);
					$ExportDoc->ExportField($evento_tipo->evt_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($evento_tipo->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($evento_tipo->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($evento_tipo->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($evento_tipo->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($evento_tipo->ExportReturnUrl());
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
