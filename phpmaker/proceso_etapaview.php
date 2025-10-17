<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proceso_etapainfo.php" ?>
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
$proceso_etapa_view = new cproceso_etapa_view();
$Page =& $proceso_etapa_view;

// Page init
$proceso_etapa_view->Page_Init();

// Page main
$proceso_etapa_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($proceso_etapa->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var proceso_etapa_view = new ew_Page("proceso_etapa_view");

// page properties
proceso_etapa_view.PageID = "view"; // page ID
proceso_etapa_view.FormID = "fproceso_etapaview"; // form ID
var EW_PAGE_ID = proceso_etapa_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
proceso_etapa_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proceso_etapa_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proceso_etapa_view.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proceso_etapa->TableCaption() ?>
<?php if ($proceso_etapa->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $proceso_etapa_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_etapa_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_etapa_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $proceso_etapa_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($proceso_etapa->Export == "") { ?>
<a href="<?php echo $proceso_etapa_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $proceso_etapa_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $proceso_etapa_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $proceso_etapa_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proceso_etapa_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($proceso_etapa->pet_cod->Visible) { // pet_cod ?>
	<tr<?php echo $proceso_etapa->pet_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_cod->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_cod->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_cod->ViewAttributes() ?>><?php echo $proceso_etapa->pet_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_prt_cod->Visible) { // pet_prt_cod ?>
	<tr<?php echo $proceso_etapa->pet_prt_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_prt_cod->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_prt_cod->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_prt_cod->ViewAttributes() ?>><?php echo $proceso_etapa->pet_prt_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_nom->Visible) { // pet_nom ?>
	<tr<?php echo $proceso_etapa->pet_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_nom->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_nom->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_nom->ViewAttributes() ?>><?php echo $proceso_etapa->pet_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_ndd->Visible) { // pet_ndd ?>
	<tr<?php echo $proceso_etapa->pet_ndd->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_ndd->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_ndd->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_ndd->ViewAttributes() ?>><?php echo $proceso_etapa->pet_ndd->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_obs->Visible) { // pet_obs ?>
	<tr<?php echo $proceso_etapa->pet_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_obs->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_obs->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_obs->ViewAttributes() ?>><?php echo $proceso_etapa->pet_obs->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_ord->Visible) { // pet_ord ?>
	<tr<?php echo $proceso_etapa->pet_ord->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_ord->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_ord->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_ord->ViewAttributes() ?>><?php echo $proceso_etapa->pet_ord->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($proceso_etapa->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$proceso_etapa_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cproceso_etapa_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'proceso_etapa';

	// Page object name
	var $PageObjName = 'proceso_etapa_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proceso_etapa;
		if ($proceso_etapa->UseTokenInUrl) $PageUrl .= "t=" . $proceso_etapa->TableVar . "&"; // Add page token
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
		global $objForm, $proceso_etapa;
		if ($proceso_etapa->UseTokenInUrl) {
			if ($objForm)
				return ($proceso_etapa->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proceso_etapa->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproceso_etapa_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proceso_etapa)
		$GLOBALS["proceso_etapa"] = new cproceso_etapa();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proceso_etapa', TRUE);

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
		global $proceso_etapa;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$proceso_etapa->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$proceso_etapa->Export = $_POST["exporttype"];
		} else {
			$proceso_etapa->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $proceso_etapa->Export; // Get export parameter, used in header
		$gsExportFile = $proceso_etapa->TableVar; // Get export file, used in header
		if (@$_GET["pet_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["pet_cod"]);
		}
		if ($proceso_etapa->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($proceso_etapa->Export == "word") {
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
		global $Language, $proceso_etapa;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["pet_cod"] <> "") {
				$proceso_etapa->pet_cod->setQueryStringValue($_GET["pet_cod"]);
				$this->arRecKey["pet_cod"] = $proceso_etapa->pet_cod->QueryStringValue;
			} else {
				$sReturnUrl = "proceso_etapalist.php"; // Return to list
			}

			// Get action
			$proceso_etapa->CurrentAction = "I"; // Display form
			switch ($proceso_etapa->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "proceso_etapalist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($proceso_etapa->Export, array("html","word","excel","xml","csv","email"))) {
				if ($proceso_etapa->Export == "email" && $proceso_etapa->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$proceso_etapa->setExportReturnUrl($proceso_etapa->ViewUrl()); // Add key
				$this->ExportData();
				if ($proceso_etapa->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "proceso_etapalist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$proceso_etapa->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $proceso_etapa;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$proceso_etapa->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$proceso_etapa->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $proceso_etapa->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$proceso_etapa->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$proceso_etapa->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$proceso_etapa->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $proceso_etapa;

		// Call Recordset Selecting event
		$proceso_etapa->Recordset_Selecting($proceso_etapa->CurrentFilter);

		// Load List page SQL
		$sSql = $proceso_etapa->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$proceso_etapa->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proceso_etapa;
		$sFilter = $proceso_etapa->KeyFilter();

		// Call Row Selecting event
		$proceso_etapa->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proceso_etapa->CurrentFilter = $sFilter;
		$sSql = $proceso_etapa->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proceso_etapa->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proceso_etapa;
		$proceso_etapa->pet_cod->setDbValue($rs->fields('pet_cod'));
		$proceso_etapa->pet_prt_cod->setDbValue($rs->fields('pet_prt_cod'));
		$proceso_etapa->pet_nom->setDbValue($rs->fields('pet_nom'));
		$proceso_etapa->pet_ndd->setDbValue($rs->fields('pet_ndd'));
		$proceso_etapa->pet_obs->setDbValue($rs->fields('pet_obs'));
		$proceso_etapa->pet_ord->setDbValue($rs->fields('pet_ord'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proceso_etapa;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "pet_cod=" . urlencode($proceso_etapa->pet_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "pet_cod=" . urlencode($proceso_etapa->pet_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "pet_cod=" . urlencode($proceso_etapa->pet_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "pet_cod=" . urlencode($proceso_etapa->pet_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "pet_cod=" . urlencode($proceso_etapa->pet_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "pet_cod=" . urlencode($proceso_etapa->pet_cod->CurrentValue);
		$this->AddUrl = $proceso_etapa->AddUrl();
		$this->EditUrl = $proceso_etapa->EditUrl();
		$this->CopyUrl = $proceso_etapa->CopyUrl();
		$this->DeleteUrl = $proceso_etapa->DeleteUrl();
		$this->ListUrl = $proceso_etapa->ListUrl();

		// Call Row_Rendering event
		$proceso_etapa->Row_Rendering();

		// Common render codes for all row types
		// pet_cod

		$proceso_etapa->pet_cod->CellCssStyle = ""; $proceso_etapa->pet_cod->CellCssClass = "";
		$proceso_etapa->pet_cod->CellAttrs = array(); $proceso_etapa->pet_cod->ViewAttrs = array(); $proceso_etapa->pet_cod->EditAttrs = array();

		// pet_prt_cod
		$proceso_etapa->pet_prt_cod->CellCssStyle = ""; $proceso_etapa->pet_prt_cod->CellCssClass = "";
		$proceso_etapa->pet_prt_cod->CellAttrs = array(); $proceso_etapa->pet_prt_cod->ViewAttrs = array(); $proceso_etapa->pet_prt_cod->EditAttrs = array();

		// pet_nom
		$proceso_etapa->pet_nom->CellCssStyle = ""; $proceso_etapa->pet_nom->CellCssClass = "";
		$proceso_etapa->pet_nom->CellAttrs = array(); $proceso_etapa->pet_nom->ViewAttrs = array(); $proceso_etapa->pet_nom->EditAttrs = array();

		// pet_ndd
		$proceso_etapa->pet_ndd->CellCssStyle = ""; $proceso_etapa->pet_ndd->CellCssClass = "";
		$proceso_etapa->pet_ndd->CellAttrs = array(); $proceso_etapa->pet_ndd->ViewAttrs = array(); $proceso_etapa->pet_ndd->EditAttrs = array();

		// pet_obs
		$proceso_etapa->pet_obs->CellCssStyle = ""; $proceso_etapa->pet_obs->CellCssClass = "";
		$proceso_etapa->pet_obs->CellAttrs = array(); $proceso_etapa->pet_obs->ViewAttrs = array(); $proceso_etapa->pet_obs->EditAttrs = array();

		// pet_ord
		$proceso_etapa->pet_ord->CellCssStyle = ""; $proceso_etapa->pet_ord->CellCssClass = "";
		$proceso_etapa->pet_ord->CellAttrs = array(); $proceso_etapa->pet_ord->ViewAttrs = array(); $proceso_etapa->pet_ord->EditAttrs = array();
		if ($proceso_etapa->RowType == EW_ROWTYPE_VIEW) { // View row

			// pet_cod
			$proceso_etapa->pet_cod->ViewValue = $proceso_etapa->pet_cod->CurrentValue;
			$proceso_etapa->pet_cod->CssStyle = "";
			$proceso_etapa->pet_cod->CssClass = "";
			$proceso_etapa->pet_cod->ViewCustomAttributes = "";

			// pet_prt_cod
			if (strval($proceso_etapa->pet_prt_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prt_cod` = " . ew_AdjustSql($proceso_etapa->pet_prt_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `prt_nom` FROM `proceso_tipo`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$proceso_etapa->pet_prt_cod->ViewValue = $rswrk->fields('prt_nom');
					$rswrk->Close();
				} else {
					$proceso_etapa->pet_prt_cod->ViewValue = $proceso_etapa->pet_prt_cod->CurrentValue;
				}
			} else {
				$proceso_etapa->pet_prt_cod->ViewValue = NULL;
			}
			$proceso_etapa->pet_prt_cod->CssStyle = "";
			$proceso_etapa->pet_prt_cod->CssClass = "";
			$proceso_etapa->pet_prt_cod->ViewCustomAttributes = "";

			// pet_nom
			$proceso_etapa->pet_nom->ViewValue = $proceso_etapa->pet_nom->CurrentValue;
			$proceso_etapa->pet_nom->CssStyle = "";
			$proceso_etapa->pet_nom->CssClass = "";
			$proceso_etapa->pet_nom->ViewCustomAttributes = "";

			// pet_ndd
			$proceso_etapa->pet_ndd->ViewValue = $proceso_etapa->pet_ndd->CurrentValue;
			$proceso_etapa->pet_ndd->CssStyle = "";
			$proceso_etapa->pet_ndd->CssClass = "";
			$proceso_etapa->pet_ndd->ViewCustomAttributes = "";

			// pet_obs
			$proceso_etapa->pet_obs->ViewValue = $proceso_etapa->pet_obs->CurrentValue;
			$proceso_etapa->pet_obs->CssStyle = "";
			$proceso_etapa->pet_obs->CssClass = "";
			$proceso_etapa->pet_obs->ViewCustomAttributes = "";

			// pet_ord
			$proceso_etapa->pet_ord->ViewValue = $proceso_etapa->pet_ord->CurrentValue;
			$proceso_etapa->pet_ord->CssStyle = "";
			$proceso_etapa->pet_ord->CssClass = "";
			$proceso_etapa->pet_ord->ViewCustomAttributes = "";

			// pet_cod
			$proceso_etapa->pet_cod->HrefValue = "";
			$proceso_etapa->pet_cod->TooltipValue = "";

			// pet_prt_cod
			$proceso_etapa->pet_prt_cod->HrefValue = "";
			$proceso_etapa->pet_prt_cod->TooltipValue = "";

			// pet_nom
			$proceso_etapa->pet_nom->HrefValue = "";
			$proceso_etapa->pet_nom->TooltipValue = "";

			// pet_ndd
			$proceso_etapa->pet_ndd->HrefValue = "";
			$proceso_etapa->pet_ndd->TooltipValue = "";

			// pet_obs
			$proceso_etapa->pet_obs->HrefValue = "";
			$proceso_etapa->pet_obs->TooltipValue = "";

			// pet_ord
			$proceso_etapa->pet_ord->HrefValue = "";
			$proceso_etapa->pet_ord->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($proceso_etapa->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proceso_etapa->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $proceso_etapa;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $proceso_etapa->SelectRecordCount();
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
		if ($proceso_etapa->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($proceso_etapa, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($proceso_etapa->pet_cod);
				$ExportDoc->ExportCaption($proceso_etapa->pet_prt_cod);
				$ExportDoc->ExportCaption($proceso_etapa->pet_nom);
				$ExportDoc->ExportCaption($proceso_etapa->pet_ndd);
				$ExportDoc->ExportCaption($proceso_etapa->pet_ord);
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
				$proceso_etapa->CssClass = "";
				$proceso_etapa->CssStyle = "";
				$proceso_etapa->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($proceso_etapa->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('pet_cod', $proceso_etapa->pet_cod->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
					$XmlDoc->AddField('pet_prt_cod', $proceso_etapa->pet_prt_cod->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
					$XmlDoc->AddField('pet_nom', $proceso_etapa->pet_nom->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
					$XmlDoc->AddField('pet_ndd', $proceso_etapa->pet_ndd->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
					$XmlDoc->AddField('pet_ord', $proceso_etapa->pet_ord->ExportValue($proceso_etapa->Export, $proceso_etapa->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($proceso_etapa->pet_cod);
					$ExportDoc->ExportField($proceso_etapa->pet_prt_cod);
					$ExportDoc->ExportField($proceso_etapa->pet_nom);
					$ExportDoc->ExportField($proceso_etapa->pet_ndd);
					$ExportDoc->ExportField($proceso_etapa->pet_ord);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($proceso_etapa->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($proceso_etapa->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($proceso_etapa->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($proceso_etapa->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($proceso_etapa->ExportReturnUrl());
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
