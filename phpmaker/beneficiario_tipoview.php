<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "beneficiario_tipoinfo.php" ?>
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
$beneficiario_tipo_view = new cbeneficiario_tipo_view();
$Page =& $beneficiario_tipo_view;

// Page init
$beneficiario_tipo_view->Page_Init();

// Page main
$beneficiario_tipo_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($beneficiario_tipo->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var beneficiario_tipo_view = new ew_Page("beneficiario_tipo_view");

// page properties
beneficiario_tipo_view.PageID = "view"; // page ID
beneficiario_tipo_view.FormID = "fbeneficiario_tipoview"; // form ID
var EW_PAGE_ID = beneficiario_tipo_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
beneficiario_tipo_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
beneficiario_tipo_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
beneficiario_tipo_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $beneficiario_tipo->TableCaption() ?>
<?php if ($beneficiario_tipo->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $beneficiario_tipo_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficiario_tipo_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficiario_tipo_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $beneficiario_tipo_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($beneficiario_tipo->Export == "") { ?>
<a href="<?php echo $beneficiario_tipo_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $beneficiario_tipo_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $beneficiario_tipo_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $beneficiario_tipo_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$beneficiario_tipo_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($beneficiario_tipo->bet_cod->Visible) { // bet_cod ?>
	<tr<?php echo $beneficiario_tipo->bet_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficiario_tipo->bet_cod->FldCaption() ?></td>
		<td<?php echo $beneficiario_tipo->bet_cod->CellAttributes() ?>>
<div<?php echo $beneficiario_tipo->bet_cod->ViewAttributes() ?>><?php echo $beneficiario_tipo->bet_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($beneficiario_tipo->bet_nom->Visible) { // bet_nom ?>
	<tr<?php echo $beneficiario_tipo->bet_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficiario_tipo->bet_nom->FldCaption() ?></td>
		<td<?php echo $beneficiario_tipo->bet_nom->CellAttributes() ?>>
<div<?php echo $beneficiario_tipo->bet_nom->ViewAttributes() ?>><?php echo $beneficiario_tipo->bet_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($beneficiario_tipo->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$beneficiario_tipo_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cbeneficiario_tipo_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'beneficiario_tipo';

	// Page object name
	var $PageObjName = 'beneficiario_tipo_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $beneficiario_tipo;
		if ($beneficiario_tipo->UseTokenInUrl) $PageUrl .= "t=" . $beneficiario_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $beneficiario_tipo;
		if ($beneficiario_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($beneficiario_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($beneficiario_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cbeneficiario_tipo_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (beneficiario_tipo)
		$GLOBALS["beneficiario_tipo"] = new cbeneficiario_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'beneficiario_tipo', TRUE);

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
		global $beneficiario_tipo;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$beneficiario_tipo->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$beneficiario_tipo->Export = $_POST["exporttype"];
		} else {
			$beneficiario_tipo->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $beneficiario_tipo->Export; // Get export parameter, used in header
		$gsExportFile = $beneficiario_tipo->TableVar; // Get export file, used in header
		if (@$_GET["bet_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["bet_cod"]);
		}
		if ($beneficiario_tipo->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($beneficiario_tipo->Export == "word") {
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
		global $Language, $beneficiario_tipo;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["bet_cod"] <> "") {
				$beneficiario_tipo->bet_cod->setQueryStringValue($_GET["bet_cod"]);
				$this->arRecKey["bet_cod"] = $beneficiario_tipo->bet_cod->QueryStringValue;
			} else {
				$sReturnUrl = "beneficiario_tipolist.php"; // Return to list
			}

			// Get action
			$beneficiario_tipo->CurrentAction = "I"; // Display form
			switch ($beneficiario_tipo->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "beneficiario_tipolist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($beneficiario_tipo->Export, array("html","word","excel","xml","csv","email"))) {
				if ($beneficiario_tipo->Export == "email" && $beneficiario_tipo->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$beneficiario_tipo->setExportReturnUrl($beneficiario_tipo->ViewUrl()); // Add key
				$this->ExportData();
				if ($beneficiario_tipo->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "beneficiario_tipolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$beneficiario_tipo->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $beneficiario_tipo;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$beneficiario_tipo->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$beneficiario_tipo->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $beneficiario_tipo->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$beneficiario_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$beneficiario_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$beneficiario_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $beneficiario_tipo;

		// Call Recordset Selecting event
		$beneficiario_tipo->Recordset_Selecting($beneficiario_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $beneficiario_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$beneficiario_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $beneficiario_tipo;
		$sFilter = $beneficiario_tipo->KeyFilter();

		// Call Row Selecting event
		$beneficiario_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$beneficiario_tipo->CurrentFilter = $sFilter;
		$sSql = $beneficiario_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$beneficiario_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $beneficiario_tipo;
		$beneficiario_tipo->bet_cod->setDbValue($rs->fields('bet_cod'));
		$beneficiario_tipo->bet_nom->setDbValue($rs->fields('bet_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $beneficiario_tipo;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "bet_cod=" . urlencode($beneficiario_tipo->bet_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "bet_cod=" . urlencode($beneficiario_tipo->bet_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "bet_cod=" . urlencode($beneficiario_tipo->bet_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "bet_cod=" . urlencode($beneficiario_tipo->bet_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "bet_cod=" . urlencode($beneficiario_tipo->bet_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "bet_cod=" . urlencode($beneficiario_tipo->bet_cod->CurrentValue);
		$this->AddUrl = $beneficiario_tipo->AddUrl();
		$this->EditUrl = $beneficiario_tipo->EditUrl();
		$this->CopyUrl = $beneficiario_tipo->CopyUrl();
		$this->DeleteUrl = $beneficiario_tipo->DeleteUrl();
		$this->ListUrl = $beneficiario_tipo->ListUrl();

		// Call Row_Rendering event
		$beneficiario_tipo->Row_Rendering();

		// Common render codes for all row types
		// bet_cod

		$beneficiario_tipo->bet_cod->CellCssStyle = ""; $beneficiario_tipo->bet_cod->CellCssClass = "";
		$beneficiario_tipo->bet_cod->CellAttrs = array(); $beneficiario_tipo->bet_cod->ViewAttrs = array(); $beneficiario_tipo->bet_cod->EditAttrs = array();

		// bet_nom
		$beneficiario_tipo->bet_nom->CellCssStyle = ""; $beneficiario_tipo->bet_nom->CellCssClass = "";
		$beneficiario_tipo->bet_nom->CellAttrs = array(); $beneficiario_tipo->bet_nom->ViewAttrs = array(); $beneficiario_tipo->bet_nom->EditAttrs = array();
		if ($beneficiario_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// bet_cod
			$beneficiario_tipo->bet_cod->ViewValue = $beneficiario_tipo->bet_cod->CurrentValue;
			$beneficiario_tipo->bet_cod->CssStyle = "";
			$beneficiario_tipo->bet_cod->CssClass = "";
			$beneficiario_tipo->bet_cod->ViewCustomAttributes = "";

			// bet_nom
			$beneficiario_tipo->bet_nom->ViewValue = $beneficiario_tipo->bet_nom->CurrentValue;
			$beneficiario_tipo->bet_nom->CssStyle = "";
			$beneficiario_tipo->bet_nom->CssClass = "";
			$beneficiario_tipo->bet_nom->ViewCustomAttributes = "";

			// bet_cod
			$beneficiario_tipo->bet_cod->HrefValue = "";
			$beneficiario_tipo->bet_cod->TooltipValue = "";

			// bet_nom
			$beneficiario_tipo->bet_nom->HrefValue = "";
			$beneficiario_tipo->bet_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($beneficiario_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$beneficiario_tipo->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $beneficiario_tipo;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $beneficiario_tipo->SelectRecordCount();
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
		if ($beneficiario_tipo->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($beneficiario_tipo, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($beneficiario_tipo->bet_cod);
				$ExportDoc->ExportCaption($beneficiario_tipo->bet_nom);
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
				$beneficiario_tipo->CssClass = "";
				$beneficiario_tipo->CssStyle = "";
				$beneficiario_tipo->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($beneficiario_tipo->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('bet_cod', $beneficiario_tipo->bet_cod->ExportValue($beneficiario_tipo->Export, $beneficiario_tipo->ExportOriginalValue));
					$XmlDoc->AddField('bet_nom', $beneficiario_tipo->bet_nom->ExportValue($beneficiario_tipo->Export, $beneficiario_tipo->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($beneficiario_tipo->bet_cod);
					$ExportDoc->ExportField($beneficiario_tipo->bet_nom);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($beneficiario_tipo->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($beneficiario_tipo->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($beneficiario_tipo->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($beneficiario_tipo->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($beneficiario_tipo->ExportReturnUrl());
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
