<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "componenteinfo.php" ?>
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
$componente_view = new ccomponente_view();
$Page =& $componente_view;

// Page init
$componente_view->Page_Init();

// Page main
$componente_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($componente->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var componente_view = new ew_Page("componente_view");

// page properties
componente_view.PageID = "view"; // page ID
componente_view.FormID = "fcomponenteview"; // form ID
var EW_PAGE_ID = componente_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
componente_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
componente_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
componente_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $componente->TableCaption() ?>
<?php if ($componente->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $componente_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $componente_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $componente_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $componente_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($componente->Export == "") { ?>
<a href="<?php echo $componente_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $componente_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $componente_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $componente_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$componente_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($componente->cmp_cod->Visible) { // cmp_cod ?>
	<tr<?php echo $componente->cmp_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_cod->FldCaption() ?></td>
		<td<?php echo $componente->cmp_cod->CellAttributes() ?>>
<div<?php echo $componente->cmp_cod->ViewAttributes() ?>><?php echo $componente->cmp_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($componente->cmp_nom->Visible) { // cmp_nom ?>
	<tr<?php echo $componente->cmp_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_nom->FldCaption() ?></td>
		<td<?php echo $componente->cmp_nom->CellAttributes() ?>>
<div<?php echo $componente->cmp_nom->ViewAttributes() ?>><?php echo $componente->cmp_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($componente->cmp_obs->Visible) { // cmp_obs ?>
	<tr<?php echo $componente->cmp_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_obs->FldCaption() ?></td>
		<td<?php echo $componente->cmp_obs->CellAttributes() ?>>
<div<?php echo $componente->cmp_obs->ViewAttributes() ?>><?php echo $componente->cmp_obs->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($componente->cmp_fin->Visible) { // cmp_fin ?>
	<tr<?php echo $componente->cmp_fin->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_fin->FldCaption() ?></td>
		<td<?php echo $componente->cmp_fin->CellAttributes() ?>>
<div<?php echo $componente->cmp_fin->ViewAttributes() ?>><?php echo $componente->cmp_fin->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($componente->cmp_ffi->Visible) { // cmp_ffi ?>
	<tr<?php echo $componente->cmp_ffi->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_ffi->FldCaption() ?></td>
		<td<?php echo $componente->cmp_ffi->CellAttributes() ?>>
<div<?php echo $componente->cmp_ffi->ViewAttributes() ?>><?php echo $componente->cmp_ffi->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($componente->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$componente_view->Page_Terminate();
?>
<?php

//
// Page class
//
class ccomponente_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'componente';

	// Page object name
	var $PageObjName = 'componente_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $componente;
		if ($componente->UseTokenInUrl) $PageUrl .= "t=" . $componente->TableVar . "&"; // Add page token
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
		global $objForm, $componente;
		if ($componente->UseTokenInUrl) {
			if ($objForm)
				return ($componente->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($componente->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccomponente_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (componente)
		$GLOBALS["componente"] = new ccomponente();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'componente', TRUE);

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
		global $componente;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$componente->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$componente->Export = $_POST["exporttype"];
		} else {
			$componente->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $componente->Export; // Get export parameter, used in header
		$gsExportFile = $componente->TableVar; // Get export file, used in header
		if (@$_GET["cmp_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["cmp_cod"]);
		}
		if ($componente->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($componente->Export == "word") {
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
		global $Language, $componente;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["cmp_cod"] <> "") {
				$componente->cmp_cod->setQueryStringValue($_GET["cmp_cod"]);
				$this->arRecKey["cmp_cod"] = $componente->cmp_cod->QueryStringValue;
			} else {
				$sReturnUrl = "componentelist.php"; // Return to list
			}

			// Get action
			$componente->CurrentAction = "I"; // Display form
			switch ($componente->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "componentelist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($componente->Export, array("html","word","excel","xml","csv","email"))) {
				if ($componente->Export == "email" && $componente->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$componente->setExportReturnUrl($componente->ViewUrl()); // Add key
				$this->ExportData();
				if ($componente->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "componentelist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$componente->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $componente;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$componente->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$componente->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $componente->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$componente->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$componente->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$componente->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $componente;

		// Call Recordset Selecting event
		$componente->Recordset_Selecting($componente->CurrentFilter);

		// Load List page SQL
		$sSql = $componente->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$componente->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $componente;
		$sFilter = $componente->KeyFilter();

		// Call Row Selecting event
		$componente->Row_Selecting($sFilter);

		// Load SQL based on filter
		$componente->CurrentFilter = $sFilter;
		$sSql = $componente->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$componente->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $componente;
		$componente->cmp_cod->setDbValue($rs->fields('cmp_cod'));
		$componente->cmp_nom->setDbValue($rs->fields('cmp_nom'));
		$componente->cmp_obs->setDbValue($rs->fields('cmp_obs'));
		$componente->cmp_fin->setDbValue($rs->fields('cmp_fin'));
		$componente->cmp_ffi->setDbValue($rs->fields('cmp_ffi'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $componente;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "cmp_cod=" . urlencode($componente->cmp_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "cmp_cod=" . urlencode($componente->cmp_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "cmp_cod=" . urlencode($componente->cmp_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "cmp_cod=" . urlencode($componente->cmp_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "cmp_cod=" . urlencode($componente->cmp_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "cmp_cod=" . urlencode($componente->cmp_cod->CurrentValue);
		$this->AddUrl = $componente->AddUrl();
		$this->EditUrl = $componente->EditUrl();
		$this->CopyUrl = $componente->CopyUrl();
		$this->DeleteUrl = $componente->DeleteUrl();
		$this->ListUrl = $componente->ListUrl();

		// Call Row_Rendering event
		$componente->Row_Rendering();

		// Common render codes for all row types
		// cmp_cod

		$componente->cmp_cod->CellCssStyle = ""; $componente->cmp_cod->CellCssClass = "";
		$componente->cmp_cod->CellAttrs = array(); $componente->cmp_cod->ViewAttrs = array(); $componente->cmp_cod->EditAttrs = array();

		// cmp_nom
		$componente->cmp_nom->CellCssStyle = ""; $componente->cmp_nom->CellCssClass = "";
		$componente->cmp_nom->CellAttrs = array(); $componente->cmp_nom->ViewAttrs = array(); $componente->cmp_nom->EditAttrs = array();

		// cmp_obs
		$componente->cmp_obs->CellCssStyle = ""; $componente->cmp_obs->CellCssClass = "";
		$componente->cmp_obs->CellAttrs = array(); $componente->cmp_obs->ViewAttrs = array(); $componente->cmp_obs->EditAttrs = array();

		// cmp_fin
		$componente->cmp_fin->CellCssStyle = ""; $componente->cmp_fin->CellCssClass = "";
		$componente->cmp_fin->CellAttrs = array(); $componente->cmp_fin->ViewAttrs = array(); $componente->cmp_fin->EditAttrs = array();

		// cmp_ffi
		$componente->cmp_ffi->CellCssStyle = ""; $componente->cmp_ffi->CellCssClass = "";
		$componente->cmp_ffi->CellAttrs = array(); $componente->cmp_ffi->ViewAttrs = array(); $componente->cmp_ffi->EditAttrs = array();
		if ($componente->RowType == EW_ROWTYPE_VIEW) { // View row

			// cmp_cod
			$componente->cmp_cod->ViewValue = $componente->cmp_cod->CurrentValue;
			$componente->cmp_cod->CssStyle = "";
			$componente->cmp_cod->CssClass = "";
			$componente->cmp_cod->ViewCustomAttributes = "";

			// cmp_nom
			$componente->cmp_nom->ViewValue = $componente->cmp_nom->CurrentValue;
			$componente->cmp_nom->CssStyle = "";
			$componente->cmp_nom->CssClass = "";
			$componente->cmp_nom->ViewCustomAttributes = "";

			// cmp_obs
			$componente->cmp_obs->ViewValue = $componente->cmp_obs->CurrentValue;
			$componente->cmp_obs->CssStyle = "";
			$componente->cmp_obs->CssClass = "";
			$componente->cmp_obs->ViewCustomAttributes = "";

			// cmp_fin
			$componente->cmp_fin->ViewValue = $componente->cmp_fin->CurrentValue;
			$componente->cmp_fin->ViewValue = ew_FormatDateTime($componente->cmp_fin->ViewValue, 5);
			$componente->cmp_fin->CssStyle = "";
			$componente->cmp_fin->CssClass = "";
			$componente->cmp_fin->ViewCustomAttributes = "";

			// cmp_ffi
			$componente->cmp_ffi->ViewValue = $componente->cmp_ffi->CurrentValue;
			$componente->cmp_ffi->ViewValue = ew_FormatDateTime($componente->cmp_ffi->ViewValue, 5);
			$componente->cmp_ffi->CssStyle = "";
			$componente->cmp_ffi->CssClass = "";
			$componente->cmp_ffi->ViewCustomAttributes = "";

			// cmp_cod
			$componente->cmp_cod->HrefValue = "";
			$componente->cmp_cod->TooltipValue = "";

			// cmp_nom
			$componente->cmp_nom->HrefValue = "";
			$componente->cmp_nom->TooltipValue = "";

			// cmp_obs
			$componente->cmp_obs->HrefValue = "";
			$componente->cmp_obs->TooltipValue = "";

			// cmp_fin
			$componente->cmp_fin->HrefValue = "";
			$componente->cmp_fin->TooltipValue = "";

			// cmp_ffi
			$componente->cmp_ffi->HrefValue = "";
			$componente->cmp_ffi->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($componente->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$componente->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $componente;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $componente->SelectRecordCount();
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
		if ($componente->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($componente, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($componente->cmp_cod);
				$ExportDoc->ExportCaption($componente->cmp_nom);
				$ExportDoc->ExportCaption($componente->cmp_obs);
				$ExportDoc->ExportCaption($componente->cmp_fin);
				$ExportDoc->ExportCaption($componente->cmp_ffi);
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
				$componente->CssClass = "";
				$componente->CssStyle = "";
				$componente->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($componente->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('cmp_cod', $componente->cmp_cod->ExportValue($componente->Export, $componente->ExportOriginalValue));
					$XmlDoc->AddField('cmp_nom', $componente->cmp_nom->ExportValue($componente->Export, $componente->ExportOriginalValue));
					$XmlDoc->AddField('cmp_obs', $componente->cmp_obs->ExportValue($componente->Export, $componente->ExportOriginalValue));
					$XmlDoc->AddField('cmp_fin', $componente->cmp_fin->ExportValue($componente->Export, $componente->ExportOriginalValue));
					$XmlDoc->AddField('cmp_ffi', $componente->cmp_ffi->ExportValue($componente->Export, $componente->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($componente->cmp_cod);
					$ExportDoc->ExportField($componente->cmp_nom);
					$ExportDoc->ExportField($componente->cmp_obs);
					$ExportDoc->ExportField($componente->cmp_fin);
					$ExportDoc->ExportField($componente->cmp_ffi);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($componente->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($componente->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($componente->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($componente->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($componente->ExportReturnUrl());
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
