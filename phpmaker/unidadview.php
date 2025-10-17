<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "unidadinfo.php" ?>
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
$unidad_view = new cunidad_view();
$Page =& $unidad_view;

// Page init
$unidad_view->Page_Init();

// Page main
$unidad_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($unidad->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var unidad_view = new ew_Page("unidad_view");

// page properties
unidad_view.PageID = "view"; // page ID
unidad_view.FormID = "funidadview"; // form ID
var EW_PAGE_ID = unidad_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
unidad_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
unidad_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
unidad_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $unidad->TableCaption() ?>
<?php if ($unidad->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $unidad_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $unidad_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $unidad_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $unidad_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($unidad->Export == "") { ?>
<a href="<?php echo $unidad_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $unidad_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $unidad_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $unidad_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$unidad_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($unidad->uni_cod->Visible) { // uni_cod ?>
	<tr<?php echo $unidad->uni_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $unidad->uni_cod->FldCaption() ?></td>
		<td<?php echo $unidad->uni_cod->CellAttributes() ?>>
<div<?php echo $unidad->uni_cod->ViewAttributes() ?>><?php echo $unidad->uni_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($unidad->uni_nom->Visible) { // uni_nom ?>
	<tr<?php echo $unidad->uni_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $unidad->uni_nom->FldCaption() ?></td>
		<td<?php echo $unidad->uni_nom->CellAttributes() ?>>
<div<?php echo $unidad->uni_nom->ViewAttributes() ?>><?php echo $unidad->uni_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($unidad->uni_abr->Visible) { // uni_abr ?>
	<tr<?php echo $unidad->uni_abr->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $unidad->uni_abr->FldCaption() ?></td>
		<td<?php echo $unidad->uni_abr->CellAttributes() ?>>
<div<?php echo $unidad->uni_abr->ViewAttributes() ?>><?php echo $unidad->uni_abr->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($unidad->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$unidad_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cunidad_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'unidad';

	// Page object name
	var $PageObjName = 'unidad_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $unidad;
		if ($unidad->UseTokenInUrl) $PageUrl .= "t=" . $unidad->TableVar . "&"; // Add page token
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
		global $objForm, $unidad;
		if ($unidad->UseTokenInUrl) {
			if ($objForm)
				return ($unidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($unidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cunidad_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (unidad)
		$GLOBALS["unidad"] = new cunidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'unidad', TRUE);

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
		global $unidad;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$unidad->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$unidad->Export = $_POST["exporttype"];
		} else {
			$unidad->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $unidad->Export; // Get export parameter, used in header
		$gsExportFile = $unidad->TableVar; // Get export file, used in header
		if (@$_GET["uni_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["uni_cod"]);
		}
		if ($unidad->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($unidad->Export == "word") {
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
		global $Language, $unidad;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["uni_cod"] <> "") {
				$unidad->uni_cod->setQueryStringValue($_GET["uni_cod"]);
				$this->arRecKey["uni_cod"] = $unidad->uni_cod->QueryStringValue;
			} else {
				$sReturnUrl = "unidadlist.php"; // Return to list
			}

			// Get action
			$unidad->CurrentAction = "I"; // Display form
			switch ($unidad->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "unidadlist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($unidad->Export, array("html","word","excel","xml","csv","email"))) {
				if ($unidad->Export == "email" && $unidad->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$unidad->setExportReturnUrl($unidad->ViewUrl()); // Add key
				$this->ExportData();
				if ($unidad->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "unidadlist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$unidad->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $unidad;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$unidad->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$unidad->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $unidad->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$unidad->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$unidad->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$unidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $unidad;

		// Call Recordset Selecting event
		$unidad->Recordset_Selecting($unidad->CurrentFilter);

		// Load List page SQL
		$sSql = $unidad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$unidad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $unidad;
		$sFilter = $unidad->KeyFilter();

		// Call Row Selecting event
		$unidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$unidad->CurrentFilter = $sFilter;
		$sSql = $unidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$unidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $unidad;
		$unidad->uni_cod->setDbValue($rs->fields('uni_cod'));
		$unidad->uni_nom->setDbValue($rs->fields('uni_nom'));
		$unidad->uni_abr->setDbValue($rs->fields('uni_abr'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $unidad;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "uni_cod=" . urlencode($unidad->uni_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "uni_cod=" . urlencode($unidad->uni_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "uni_cod=" . urlencode($unidad->uni_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "uni_cod=" . urlencode($unidad->uni_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "uni_cod=" . urlencode($unidad->uni_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "uni_cod=" . urlencode($unidad->uni_cod->CurrentValue);
		$this->AddUrl = $unidad->AddUrl();
		$this->EditUrl = $unidad->EditUrl();
		$this->CopyUrl = $unidad->CopyUrl();
		$this->DeleteUrl = $unidad->DeleteUrl();
		$this->ListUrl = $unidad->ListUrl();

		// Call Row_Rendering event
		$unidad->Row_Rendering();

		// Common render codes for all row types
		// uni_cod

		$unidad->uni_cod->CellCssStyle = ""; $unidad->uni_cod->CellCssClass = "";
		$unidad->uni_cod->CellAttrs = array(); $unidad->uni_cod->ViewAttrs = array(); $unidad->uni_cod->EditAttrs = array();

		// uni_nom
		$unidad->uni_nom->CellCssStyle = ""; $unidad->uni_nom->CellCssClass = "";
		$unidad->uni_nom->CellAttrs = array(); $unidad->uni_nom->ViewAttrs = array(); $unidad->uni_nom->EditAttrs = array();

		// uni_abr
		$unidad->uni_abr->CellCssStyle = ""; $unidad->uni_abr->CellCssClass = "";
		$unidad->uni_abr->CellAttrs = array(); $unidad->uni_abr->ViewAttrs = array(); $unidad->uni_abr->EditAttrs = array();
		if ($unidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// uni_cod
			$unidad->uni_cod->ViewValue = $unidad->uni_cod->CurrentValue;
			$unidad->uni_cod->CssStyle = "";
			$unidad->uni_cod->CssClass = "";
			$unidad->uni_cod->ViewCustomAttributes = "";

			// uni_nom
			$unidad->uni_nom->ViewValue = $unidad->uni_nom->CurrentValue;
			$unidad->uni_nom->CssStyle = "";
			$unidad->uni_nom->CssClass = "";
			$unidad->uni_nom->ViewCustomAttributes = "";

			// uni_abr
			$unidad->uni_abr->ViewValue = $unidad->uni_abr->CurrentValue;
			$unidad->uni_abr->CssStyle = "";
			$unidad->uni_abr->CssClass = "";
			$unidad->uni_abr->ViewCustomAttributes = "";

			// uni_cod
			$unidad->uni_cod->HrefValue = "";
			$unidad->uni_cod->TooltipValue = "";

			// uni_nom
			$unidad->uni_nom->HrefValue = "";
			$unidad->uni_nom->TooltipValue = "";

			// uni_abr
			$unidad->uni_abr->HrefValue = "";
			$unidad->uni_abr->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($unidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$unidad->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $unidad;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $unidad->SelectRecordCount();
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
		if ($unidad->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($unidad, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($unidad->uni_cod);
				$ExportDoc->ExportCaption($unidad->uni_nom);
				$ExportDoc->ExportCaption($unidad->uni_abr);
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
				$unidad->CssClass = "";
				$unidad->CssStyle = "";
				$unidad->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($unidad->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('uni_cod', $unidad->uni_cod->ExportValue($unidad->Export, $unidad->ExportOriginalValue));
					$XmlDoc->AddField('uni_nom', $unidad->uni_nom->ExportValue($unidad->Export, $unidad->ExportOriginalValue));
					$XmlDoc->AddField('uni_abr', $unidad->uni_abr->ExportValue($unidad->Export, $unidad->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($unidad->uni_cod);
					$ExportDoc->ExportField($unidad->uni_nom);
					$ExportDoc->ExportField($unidad->uni_abr);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($unidad->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($unidad->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($unidad->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($unidad->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($unidad->ExportReturnUrl());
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
