<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "area_tematicainfo.php" ?>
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
$area_tematica_view = new carea_tematica_view();
$Page =& $area_tematica_view;

// Page init
$area_tematica_view->Page_Init();

// Page main
$area_tematica_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($area_tematica->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var area_tematica_view = new ew_Page("area_tematica_view");

// page properties
area_tematica_view.PageID = "view"; // page ID
area_tematica_view.FormID = "farea_tematicaview"; // form ID
var EW_PAGE_ID = area_tematica_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
area_tematica_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
area_tematica_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
area_tematica_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $area_tematica->TableCaption() ?>
<?php if ($area_tematica->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $area_tematica_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $area_tematica_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $area_tematica_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $area_tematica_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($area_tematica->Export == "") { ?>
<a href="<?php echo $area_tematica_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $area_tematica_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $area_tematica_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $area_tematica_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$area_tematica_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($area_tematica->ate_cod->Visible) { // ate_cod ?>
	<tr<?php echo $area_tematica->ate_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $area_tematica->ate_cod->FldCaption() ?></td>
		<td<?php echo $area_tematica->ate_cod->CellAttributes() ?>>
<div<?php echo $area_tematica->ate_cod->ViewAttributes() ?>><?php echo $area_tematica->ate_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($area_tematica->ate_nom->Visible) { // ate_nom ?>
	<tr<?php echo $area_tematica->ate_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $area_tematica->ate_nom->FldCaption() ?></td>
		<td<?php echo $area_tematica->ate_nom->CellAttributes() ?>>
<div<?php echo $area_tematica->ate_nom->ViewAttributes() ?>><?php echo $area_tematica->ate_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($area_tematica->ate_des->Visible) { // ate_des ?>
	<tr<?php echo $area_tematica->ate_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $area_tematica->ate_des->FldCaption() ?></td>
		<td<?php echo $area_tematica->ate_des->CellAttributes() ?>>
<div<?php echo $area_tematica->ate_des->ViewAttributes() ?>><?php echo $area_tematica->ate_des->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($area_tematica->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$area_tematica_view->Page_Terminate();
?>
<?php

//
// Page class
//
class carea_tematica_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'area_tematica';

	// Page object name
	var $PageObjName = 'area_tematica_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $area_tematica;
		if ($area_tematica->UseTokenInUrl) $PageUrl .= "t=" . $area_tematica->TableVar . "&"; // Add page token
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
		global $objForm, $area_tematica;
		if ($area_tematica->UseTokenInUrl) {
			if ($objForm)
				return ($area_tematica->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($area_tematica->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function carea_tematica_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (area_tematica)
		$GLOBALS["area_tematica"] = new carea_tematica();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'area_tematica', TRUE);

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
		global $area_tematica;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$area_tematica->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$area_tematica->Export = $_POST["exporttype"];
		} else {
			$area_tematica->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $area_tematica->Export; // Get export parameter, used in header
		$gsExportFile = $area_tematica->TableVar; // Get export file, used in header
		if (@$_GET["ate_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["ate_cod"]);
		}
		if ($area_tematica->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($area_tematica->Export == "word") {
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
		global $Language, $area_tematica;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["ate_cod"] <> "") {
				$area_tematica->ate_cod->setQueryStringValue($_GET["ate_cod"]);
				$this->arRecKey["ate_cod"] = $area_tematica->ate_cod->QueryStringValue;
			} else {
				$sReturnUrl = "area_tematicalist.php"; // Return to list
			}

			// Get action
			$area_tematica->CurrentAction = "I"; // Display form
			switch ($area_tematica->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "area_tematicalist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($area_tematica->Export, array("html","word","excel","xml","csv","email"))) {
				if ($area_tematica->Export == "email" && $area_tematica->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$area_tematica->setExportReturnUrl($area_tematica->ViewUrl()); // Add key
				$this->ExportData();
				if ($area_tematica->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "area_tematicalist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$area_tematica->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $area_tematica;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$area_tematica->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$area_tematica->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $area_tematica->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$area_tematica->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$area_tematica->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$area_tematica->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $area_tematica;

		// Call Recordset Selecting event
		$area_tematica->Recordset_Selecting($area_tematica->CurrentFilter);

		// Load List page SQL
		$sSql = $area_tematica->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$area_tematica->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $area_tematica;
		$sFilter = $area_tematica->KeyFilter();

		// Call Row Selecting event
		$area_tematica->Row_Selecting($sFilter);

		// Load SQL based on filter
		$area_tematica->CurrentFilter = $sFilter;
		$sSql = $area_tematica->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$area_tematica->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $area_tematica;
		$area_tematica->ate_cod->setDbValue($rs->fields('ate_cod'));
		$area_tematica->ate_nom->setDbValue($rs->fields('ate_nom'));
		$area_tematica->ate_des->setDbValue($rs->fields('ate_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $area_tematica;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "ate_cod=" . urlencode($area_tematica->ate_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "ate_cod=" . urlencode($area_tematica->ate_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "ate_cod=" . urlencode($area_tematica->ate_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "ate_cod=" . urlencode($area_tematica->ate_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "ate_cod=" . urlencode($area_tematica->ate_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "ate_cod=" . urlencode($area_tematica->ate_cod->CurrentValue);
		$this->AddUrl = $area_tematica->AddUrl();
		$this->EditUrl = $area_tematica->EditUrl();
		$this->CopyUrl = $area_tematica->CopyUrl();
		$this->DeleteUrl = $area_tematica->DeleteUrl();
		$this->ListUrl = $area_tematica->ListUrl();

		// Call Row_Rendering event
		$area_tematica->Row_Rendering();

		// Common render codes for all row types
		// ate_cod

		$area_tematica->ate_cod->CellCssStyle = ""; $area_tematica->ate_cod->CellCssClass = "";
		$area_tematica->ate_cod->CellAttrs = array(); $area_tematica->ate_cod->ViewAttrs = array(); $area_tematica->ate_cod->EditAttrs = array();

		// ate_nom
		$area_tematica->ate_nom->CellCssStyle = ""; $area_tematica->ate_nom->CellCssClass = "";
		$area_tematica->ate_nom->CellAttrs = array(); $area_tematica->ate_nom->ViewAttrs = array(); $area_tematica->ate_nom->EditAttrs = array();

		// ate_des
		$area_tematica->ate_des->CellCssStyle = ""; $area_tematica->ate_des->CellCssClass = "";
		$area_tematica->ate_des->CellAttrs = array(); $area_tematica->ate_des->ViewAttrs = array(); $area_tematica->ate_des->EditAttrs = array();
		if ($area_tematica->RowType == EW_ROWTYPE_VIEW) { // View row

			// ate_cod
			$area_tematica->ate_cod->ViewValue = $area_tematica->ate_cod->CurrentValue;
			$area_tematica->ate_cod->CssStyle = "";
			$area_tematica->ate_cod->CssClass = "";
			$area_tematica->ate_cod->ViewCustomAttributes = "";

			// ate_nom
			$area_tematica->ate_nom->ViewValue = $area_tematica->ate_nom->CurrentValue;
			$area_tematica->ate_nom->CssStyle = "";
			$area_tematica->ate_nom->CssClass = "";
			$area_tematica->ate_nom->ViewCustomAttributes = "";

			// ate_des
			$area_tematica->ate_des->ViewValue = $area_tematica->ate_des->CurrentValue;
			$area_tematica->ate_des->CssStyle = "";
			$area_tematica->ate_des->CssClass = "";
			$area_tematica->ate_des->ViewCustomAttributes = "";

			// ate_cod
			$area_tematica->ate_cod->HrefValue = "";
			$area_tematica->ate_cod->TooltipValue = "";

			// ate_nom
			$area_tematica->ate_nom->HrefValue = "";
			$area_tematica->ate_nom->TooltipValue = "";

			// ate_des
			$area_tematica->ate_des->HrefValue = "";
			$area_tematica->ate_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($area_tematica->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$area_tematica->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $area_tematica;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $area_tematica->SelectRecordCount();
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
		if ($area_tematica->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($area_tematica, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($area_tematica->ate_cod);
				$ExportDoc->ExportCaption($area_tematica->ate_nom);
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
				$area_tematica->CssClass = "";
				$area_tematica->CssStyle = "";
				$area_tematica->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($area_tematica->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('ate_cod', $area_tematica->ate_cod->ExportValue($area_tematica->Export, $area_tematica->ExportOriginalValue));
					$XmlDoc->AddField('ate_nom', $area_tematica->ate_nom->ExportValue($area_tematica->Export, $area_tematica->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($area_tematica->ate_cod);
					$ExportDoc->ExportField($area_tematica->ate_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($area_tematica->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($area_tematica->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($area_tematica->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($area_tematica->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($area_tematica->ExportReturnUrl());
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
