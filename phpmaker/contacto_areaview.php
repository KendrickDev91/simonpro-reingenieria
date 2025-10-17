<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_areainfo.php" ?>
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
$contacto_area_view = new ccontacto_area_view();
$Page =& $contacto_area_view;

// Page init
$contacto_area_view->Page_Init();

// Page main
$contacto_area_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($contacto_area->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_area_view = new ew_Page("contacto_area_view");

// page properties
contacto_area_view.PageID = "view"; // page ID
contacto_area_view.FormID = "fcontacto_areaview"; // form ID
var EW_PAGE_ID = contacto_area_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
contacto_area_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_area_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_area_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_area->TableCaption() ?>
<?php if ($contacto_area->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $contacto_area_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_area_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_area_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $contacto_area_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($contacto_area->Export == "") { ?>
<a href="<?php echo $contacto_area_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $contacto_area_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $contacto_area_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $contacto_area_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_area_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($contacto_area->car_cod->Visible) { // car_cod ?>
	<tr<?php echo $contacto_area->car_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_area->car_cod->FldCaption() ?></td>
		<td<?php echo $contacto_area->car_cod->CellAttributes() ?>>
<div<?php echo $contacto_area->car_cod->ViewAttributes() ?>><?php echo $contacto_area->car_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($contacto_area->car_nom->Visible) { // car_nom ?>
	<tr<?php echo $contacto_area->car_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_area->car_nom->FldCaption() ?></td>
		<td<?php echo $contacto_area->car_nom->CellAttributes() ?>>
<div<?php echo $contacto_area->car_nom->ViewAttributes() ?>><?php echo $contacto_area->car_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($contacto_area->car_des->Visible) { // car_des ?>
	<tr<?php echo $contacto_area->car_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_area->car_des->FldCaption() ?></td>
		<td<?php echo $contacto_area->car_des->CellAttributes() ?>>
<div<?php echo $contacto_area->car_des->ViewAttributes() ?>><?php echo $contacto_area->car_des->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($contacto_area->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$contacto_area_view->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_area_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'contacto_area';

	// Page object name
	var $PageObjName = 'contacto_area_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_area;
		if ($contacto_area->UseTokenInUrl) $PageUrl .= "t=" . $contacto_area->TableVar . "&"; // Add page token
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
		global $objForm, $contacto_area;
		if ($contacto_area->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_area->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_area->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_area_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_area)
		$GLOBALS["contacto_area"] = new ccontacto_area();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_area', TRUE);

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
		global $contacto_area;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$contacto_area->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$contacto_area->Export = $_POST["exporttype"];
		} else {
			$contacto_area->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $contacto_area->Export; // Get export parameter, used in header
		$gsExportFile = $contacto_area->TableVar; // Get export file, used in header
		if (@$_GET["car_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["car_cod"]);
		}
		if ($contacto_area->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($contacto_area->Export == "word") {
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
		global $Language, $contacto_area;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["car_cod"] <> "") {
				$contacto_area->car_cod->setQueryStringValue($_GET["car_cod"]);
				$this->arRecKey["car_cod"] = $contacto_area->car_cod->QueryStringValue;
			} else {
				$sReturnUrl = "contacto_arealist.php"; // Return to list
			}

			// Get action
			$contacto_area->CurrentAction = "I"; // Display form
			switch ($contacto_area->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "contacto_arealist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($contacto_area->Export, array("html","word","excel","xml","csv","email"))) {
				if ($contacto_area->Export == "email" && $contacto_area->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$contacto_area->setExportReturnUrl($contacto_area->ViewUrl()); // Add key
				$this->ExportData();
				if ($contacto_area->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "contacto_arealist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$contacto_area->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $contacto_area;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$contacto_area->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$contacto_area->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $contacto_area->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$contacto_area->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$contacto_area->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$contacto_area->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $contacto_area;

		// Call Recordset Selecting event
		$contacto_area->Recordset_Selecting($contacto_area->CurrentFilter);

		// Load List page SQL
		$sSql = $contacto_area->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$contacto_area->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_area;
		$sFilter = $contacto_area->KeyFilter();

		// Call Row Selecting event
		$contacto_area->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_area->CurrentFilter = $sFilter;
		$sSql = $contacto_area->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_area->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_area;
		$contacto_area->car_cod->setDbValue($rs->fields('car_cod'));
		$contacto_area->car_nom->setDbValue($rs->fields('car_nom'));
		$contacto_area->car_des->setDbValue($rs->fields('car_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_area;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "car_cod=" . urlencode($contacto_area->car_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "car_cod=" . urlencode($contacto_area->car_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "car_cod=" . urlencode($contacto_area->car_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "car_cod=" . urlencode($contacto_area->car_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "car_cod=" . urlencode($contacto_area->car_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "car_cod=" . urlencode($contacto_area->car_cod->CurrentValue);
		$this->AddUrl = $contacto_area->AddUrl();
		$this->EditUrl = $contacto_area->EditUrl();
		$this->CopyUrl = $contacto_area->CopyUrl();
		$this->DeleteUrl = $contacto_area->DeleteUrl();
		$this->ListUrl = $contacto_area->ListUrl();

		// Call Row_Rendering event
		$contacto_area->Row_Rendering();

		// Common render codes for all row types
		// car_cod

		$contacto_area->car_cod->CellCssStyle = ""; $contacto_area->car_cod->CellCssClass = "";
		$contacto_area->car_cod->CellAttrs = array(); $contacto_area->car_cod->ViewAttrs = array(); $contacto_area->car_cod->EditAttrs = array();

		// car_nom
		$contacto_area->car_nom->CellCssStyle = ""; $contacto_area->car_nom->CellCssClass = "";
		$contacto_area->car_nom->CellAttrs = array(); $contacto_area->car_nom->ViewAttrs = array(); $contacto_area->car_nom->EditAttrs = array();

		// car_des
		$contacto_area->car_des->CellCssStyle = ""; $contacto_area->car_des->CellCssClass = "";
		$contacto_area->car_des->CellAttrs = array(); $contacto_area->car_des->ViewAttrs = array(); $contacto_area->car_des->EditAttrs = array();
		if ($contacto_area->RowType == EW_ROWTYPE_VIEW) { // View row

			// car_cod
			$contacto_area->car_cod->ViewValue = $contacto_area->car_cod->CurrentValue;
			$contacto_area->car_cod->CssStyle = "";
			$contacto_area->car_cod->CssClass = "";
			$contacto_area->car_cod->ViewCustomAttributes = "";

			// car_nom
			$contacto_area->car_nom->ViewValue = $contacto_area->car_nom->CurrentValue;
			$contacto_area->car_nom->CssStyle = "";
			$contacto_area->car_nom->CssClass = "";
			$contacto_area->car_nom->ViewCustomAttributes = "";

			// car_des
			$contacto_area->car_des->ViewValue = $contacto_area->car_des->CurrentValue;
			$contacto_area->car_des->CssStyle = "";
			$contacto_area->car_des->CssClass = "";
			$contacto_area->car_des->ViewCustomAttributes = "";

			// car_cod
			$contacto_area->car_cod->HrefValue = "";
			$contacto_area->car_cod->TooltipValue = "";

			// car_nom
			$contacto_area->car_nom->HrefValue = "";
			$contacto_area->car_nom->TooltipValue = "";

			// car_des
			$contacto_area->car_des->HrefValue = "";
			$contacto_area->car_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($contacto_area->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_area->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $contacto_area;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $contacto_area->SelectRecordCount();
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
		if ($contacto_area->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($contacto_area, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($contacto_area->car_cod);
				$ExportDoc->ExportCaption($contacto_area->car_nom);
				$ExportDoc->ExportCaption($contacto_area->car_des);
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
				$contacto_area->CssClass = "";
				$contacto_area->CssStyle = "";
				$contacto_area->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($contacto_area->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('car_cod', $contacto_area->car_cod->ExportValue($contacto_area->Export, $contacto_area->ExportOriginalValue));
					$XmlDoc->AddField('car_nom', $contacto_area->car_nom->ExportValue($contacto_area->Export, $contacto_area->ExportOriginalValue));
					$XmlDoc->AddField('car_des', $contacto_area->car_des->ExportValue($contacto_area->Export, $contacto_area->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($contacto_area->car_cod);
					$ExportDoc->ExportField($contacto_area->car_nom);
					$ExportDoc->ExportField($contacto_area->car_des);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($contacto_area->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($contacto_area->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($contacto_area->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($contacto_area->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($contacto_area->ExportReturnUrl());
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
