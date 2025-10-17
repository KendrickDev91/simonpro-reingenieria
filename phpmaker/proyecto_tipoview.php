<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proyecto_tipoinfo.php" ?>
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
$proyecto_tipo_view = new cproyecto_tipo_view();
$Page =& $proyecto_tipo_view;

// Page init
$proyecto_tipo_view->Page_Init();

// Page main
$proyecto_tipo_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($proyecto_tipo->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var proyecto_tipo_view = new ew_Page("proyecto_tipo_view");

// page properties
proyecto_tipo_view.PageID = "view"; // page ID
proyecto_tipo_view.FormID = "fproyecto_tipoview"; // form ID
var EW_PAGE_ID = proyecto_tipo_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
proyecto_tipo_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proyecto_tipo_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proyecto_tipo_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proyecto_tipo->TableCaption() ?>
<?php if ($proyecto_tipo->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $proyecto_tipo_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proyecto_tipo_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proyecto_tipo_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proyecto_tipo_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($proyecto_tipo->Export == "") { ?>
<a href="<?php echo $proyecto_tipo_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $proyecto_tipo_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $proyecto_tipo_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $proyecto_tipo_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proyecto_tipo_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($proyecto_tipo->pti_cod->Visible) { // pti_cod ?>
	<tr<?php echo $proyecto_tipo->pti_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_tipo->pti_cod->FldCaption() ?></td>
		<td<?php echo $proyecto_tipo->pti_cod->CellAttributes() ?>>
<div<?php echo $proyecto_tipo->pti_cod->ViewAttributes() ?>><?php echo $proyecto_tipo->pti_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($proyecto_tipo->pti_nom->Visible) { // pti_nom ?>
	<tr<?php echo $proyecto_tipo->pti_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_tipo->pti_nom->FldCaption() ?></td>
		<td<?php echo $proyecto_tipo->pti_nom->CellAttributes() ?>>
<div<?php echo $proyecto_tipo->pti_nom->ViewAttributes() ?>><?php echo $proyecto_tipo->pti_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($proyecto_tipo->pti_cmp_cod->Visible) { // pti_cmp_cod ?>
	<tr<?php echo $proyecto_tipo->pti_cmp_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_tipo->pti_cmp_cod->FldCaption() ?></td>
		<td<?php echo $proyecto_tipo->pti_cmp_cod->CellAttributes() ?>>
<div<?php echo $proyecto_tipo->pti_cmp_cod->ViewAttributes() ?>><?php echo $proyecto_tipo->pti_cmp_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($proyecto_tipo->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$proyecto_tipo_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cproyecto_tipo_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'proyecto_tipo';

	// Page object name
	var $PageObjName = 'proyecto_tipo_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proyecto_tipo;
		if ($proyecto_tipo->UseTokenInUrl) $PageUrl .= "t=" . $proyecto_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $proyecto_tipo;
		if ($proyecto_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($proyecto_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proyecto_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproyecto_tipo_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proyecto_tipo)
		$GLOBALS["proyecto_tipo"] = new cproyecto_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proyecto_tipo', TRUE);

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
		global $proyecto_tipo;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$proyecto_tipo->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$proyecto_tipo->Export = $_POST["exporttype"];
		} else {
			$proyecto_tipo->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $proyecto_tipo->Export; // Get export parameter, used in header
		$gsExportFile = $proyecto_tipo->TableVar; // Get export file, used in header
		if (@$_GET["pti_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["pti_cod"]);
		}
		if ($proyecto_tipo->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($proyecto_tipo->Export == "word") {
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
		global $Language, $proyecto_tipo;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["pti_cod"] <> "") {
				$proyecto_tipo->pti_cod->setQueryStringValue($_GET["pti_cod"]);
				$this->arRecKey["pti_cod"] = $proyecto_tipo->pti_cod->QueryStringValue;
			} else {
				$sReturnUrl = "proyecto_tipolist.php"; // Return to list
			}

			// Get action
			$proyecto_tipo->CurrentAction = "I"; // Display form
			switch ($proyecto_tipo->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "proyecto_tipolist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($proyecto_tipo->Export, array("html","word","excel","xml","csv","email"))) {
				if ($proyecto_tipo->Export == "email" && $proyecto_tipo->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$proyecto_tipo->setExportReturnUrl($proyecto_tipo->ViewUrl()); // Add key
				$this->ExportData();
				if ($proyecto_tipo->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "proyecto_tipolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$proyecto_tipo->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $proyecto_tipo;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$proyecto_tipo->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$proyecto_tipo->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $proyecto_tipo->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$proyecto_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$proyecto_tipo->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$proyecto_tipo->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $proyecto_tipo;

		// Call Recordset Selecting event
		$proyecto_tipo->Recordset_Selecting($proyecto_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $proyecto_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$proyecto_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proyecto_tipo;
		$sFilter = $proyecto_tipo->KeyFilter();

		// Call Row Selecting event
		$proyecto_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proyecto_tipo->CurrentFilter = $sFilter;
		$sSql = $proyecto_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proyecto_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proyecto_tipo;
		$proyecto_tipo->pti_cod->setDbValue($rs->fields('pti_cod'));
		$proyecto_tipo->pti_nom->setDbValue($rs->fields('pti_nom'));
		$proyecto_tipo->pti_cmp_cod->setDbValue($rs->fields('pti_cmp_cod'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proyecto_tipo;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "pti_cod=" . urlencode($proyecto_tipo->pti_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "pti_cod=" . urlencode($proyecto_tipo->pti_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "pti_cod=" . urlencode($proyecto_tipo->pti_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "pti_cod=" . urlencode($proyecto_tipo->pti_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "pti_cod=" . urlencode($proyecto_tipo->pti_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "pti_cod=" . urlencode($proyecto_tipo->pti_cod->CurrentValue);
		$this->AddUrl = $proyecto_tipo->AddUrl();
		$this->EditUrl = $proyecto_tipo->EditUrl();
		$this->CopyUrl = $proyecto_tipo->CopyUrl();
		$this->DeleteUrl = $proyecto_tipo->DeleteUrl();
		$this->ListUrl = $proyecto_tipo->ListUrl();

		// Call Row_Rendering event
		$proyecto_tipo->Row_Rendering();

		// Common render codes for all row types
		// pti_cod

		$proyecto_tipo->pti_cod->CellCssStyle = ""; $proyecto_tipo->pti_cod->CellCssClass = "";
		$proyecto_tipo->pti_cod->CellAttrs = array(); $proyecto_tipo->pti_cod->ViewAttrs = array(); $proyecto_tipo->pti_cod->EditAttrs = array();

		// pti_nom
		$proyecto_tipo->pti_nom->CellCssStyle = ""; $proyecto_tipo->pti_nom->CellCssClass = "";
		$proyecto_tipo->pti_nom->CellAttrs = array(); $proyecto_tipo->pti_nom->ViewAttrs = array(); $proyecto_tipo->pti_nom->EditAttrs = array();

		// pti_cmp_cod
		$proyecto_tipo->pti_cmp_cod->CellCssStyle = ""; $proyecto_tipo->pti_cmp_cod->CellCssClass = "";
		$proyecto_tipo->pti_cmp_cod->CellAttrs = array(); $proyecto_tipo->pti_cmp_cod->ViewAttrs = array(); $proyecto_tipo->pti_cmp_cod->EditAttrs = array();
		if ($proyecto_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// pti_cod
			$proyecto_tipo->pti_cod->ViewValue = $proyecto_tipo->pti_cod->CurrentValue;
			$proyecto_tipo->pti_cod->CssStyle = "";
			$proyecto_tipo->pti_cod->CssClass = "";
			$proyecto_tipo->pti_cod->ViewCustomAttributes = "";

			// pti_nom
			$proyecto_tipo->pti_nom->ViewValue = $proyecto_tipo->pti_nom->CurrentValue;
			$proyecto_tipo->pti_nom->CssStyle = "";
			$proyecto_tipo->pti_nom->CssClass = "";
			$proyecto_tipo->pti_nom->ViewCustomAttributes = "";

			// pti_cmp_cod
			if (strval($proyecto_tipo->pti_cmp_cod->CurrentValue) <> "") {
				$sFilterWrk = "`cmp_cod` = " . ew_AdjustSql($proyecto_tipo->pti_cmp_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `cmp_nom` FROM `componente`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$proyecto_tipo->pti_cmp_cod->ViewValue = $rswrk->fields('cmp_nom');
					$rswrk->Close();
				} else {
					$proyecto_tipo->pti_cmp_cod->ViewValue = $proyecto_tipo->pti_cmp_cod->CurrentValue;
				}
			} else {
				$proyecto_tipo->pti_cmp_cod->ViewValue = NULL;
			}
			$proyecto_tipo->pti_cmp_cod->CssStyle = "";
			$proyecto_tipo->pti_cmp_cod->CssClass = "";
			$proyecto_tipo->pti_cmp_cod->ViewCustomAttributes = "";

			// pti_cod
			$proyecto_tipo->pti_cod->HrefValue = "";
			$proyecto_tipo->pti_cod->TooltipValue = "";

			// pti_nom
			$proyecto_tipo->pti_nom->HrefValue = "";
			$proyecto_tipo->pti_nom->TooltipValue = "";

			// pti_cmp_cod
			$proyecto_tipo->pti_cmp_cod->HrefValue = "";
			$proyecto_tipo->pti_cmp_cod->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($proyecto_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proyecto_tipo->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $proyecto_tipo;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $proyecto_tipo->SelectRecordCount();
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
		if ($proyecto_tipo->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($proyecto_tipo, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($proyecto_tipo->pti_cod);
				$ExportDoc->ExportCaption($proyecto_tipo->pti_nom);
				$ExportDoc->ExportCaption($proyecto_tipo->pti_cmp_cod);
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
				$proyecto_tipo->CssClass = "";
				$proyecto_tipo->CssStyle = "";
				$proyecto_tipo->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($proyecto_tipo->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('pti_cod', $proyecto_tipo->pti_cod->ExportValue($proyecto_tipo->Export, $proyecto_tipo->ExportOriginalValue));
					$XmlDoc->AddField('pti_nom', $proyecto_tipo->pti_nom->ExportValue($proyecto_tipo->Export, $proyecto_tipo->ExportOriginalValue));
					$XmlDoc->AddField('pti_cmp_cod', $proyecto_tipo->pti_cmp_cod->ExportValue($proyecto_tipo->Export, $proyecto_tipo->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($proyecto_tipo->pti_cod);
					$ExportDoc->ExportField($proyecto_tipo->pti_nom);
					$ExportDoc->ExportField($proyecto_tipo->pti_cmp_cod);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($proyecto_tipo->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($proyecto_tipo->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($proyecto_tipo->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($proyecto_tipo->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($proyecto_tipo->ExportReturnUrl());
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
