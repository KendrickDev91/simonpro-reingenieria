<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "programainfo.php" ?>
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
$programa_delete = new cprograma_delete();
$Page =& $programa_delete;

// Page init
$programa_delete->Page_Init();

// Page main
$programa_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var programa_delete = new ew_Page("programa_delete");

// page properties
programa_delete.PageID = "delete"; // page ID
programa_delete.FormID = "fprogramadelete"; // form ID
var EW_PAGE_ID = programa_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
programa_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
programa_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
programa_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $programa_delete->LoadRecordset())
	$programa_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($programa_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$programa_delete->Page_Terminate("programalist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $programa->TableCaption() ?><br><br>
<a href="<?php echo $programa->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$programa_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="programa">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($programa_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $programa->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $programa->pgr_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $programa->pgr_nom->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$programa_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$programa_delete->lRecCnt++;

	// Set row properties
	$programa->CssClass = "";
	$programa->CssStyle = "";
	$programa->RowAttrs = array();
	$programa->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$programa_delete->LoadRowValues($rs);

	// Render row
	$programa_delete->RenderRow();
?>
	<tr<?php echo $programa->RowAttributes() ?>>
		<td<?php echo $programa->pgr_cod->CellAttributes() ?>>
<div<?php echo $programa->pgr_cod->ViewAttributes() ?>><?php echo $programa->pgr_cod->ListViewValue() ?></div></td>
		<td<?php echo $programa->pgr_nom->CellAttributes() ?>>
<div<?php echo $programa->pgr_nom->ViewAttributes() ?>><?php echo $programa->pgr_nom->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$programa_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cprograma_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'programa';

	// Page object name
	var $PageObjName = 'programa_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $programa;
		if ($programa->UseTokenInUrl) $PageUrl .= "t=" . $programa->TableVar . "&"; // Add page token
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
		global $objForm, $programa;
		if ($programa->UseTokenInUrl) {
			if ($objForm)
				return ($programa->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($programa->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cprograma_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (programa)
		$GLOBALS["programa"] = new cprograma();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'programa', TRUE);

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
		global $programa;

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $programa;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["pgr_cod"] <> "") {
			$programa->pgr_cod->setQueryStringValue($_GET["pgr_cod"]);
			if (!is_numeric($programa->pgr_cod->QueryStringValue))
				$this->Page_Terminate("programalist.php"); // Prevent SQL injection, exit
			$sKey .= $programa->pgr_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("programalist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("programalist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`pgr_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in programa class, programainfo.php

		$programa->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$programa->CurrentAction = $_POST["a_delete"];
		} else {
			$programa->CurrentAction = "I"; // Display record
		}
		switch ($programa->CurrentAction) {
			case "D": // Delete
				$programa->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($programa->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $programa;
		$DeleteRows = TRUE;
		$sWrkFilter = $programa->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in programa class, programainfo.php

		$programa->CurrentFilter = $sWrkFilter;
		$sSql = $programa->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $programa->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['pgr_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($programa->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($programa->CancelMessage <> "") {
				$this->setMessage($programa->CancelMessage);
				$programa->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$programa->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $programa;

		// Call Recordset Selecting event
		$programa->Recordset_Selecting($programa->CurrentFilter);

		// Load List page SQL
		$sSql = $programa->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$programa->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $programa;
		$sFilter = $programa->KeyFilter();

		// Call Row Selecting event
		$programa->Row_Selecting($sFilter);

		// Load SQL based on filter
		$programa->CurrentFilter = $sFilter;
		$sSql = $programa->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$programa->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $programa;
		$programa->pgr_cod->setDbValue($rs->fields('pgr_cod'));
		$programa->pgr_nom->setDbValue($rs->fields('pgr_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $programa;

		// Initialize URLs
		// Call Row_Rendering event

		$programa->Row_Rendering();

		// Common render codes for all row types
		// pgr_cod

		$programa->pgr_cod->CellCssStyle = ""; $programa->pgr_cod->CellCssClass = "";
		$programa->pgr_cod->CellAttrs = array(); $programa->pgr_cod->ViewAttrs = array(); $programa->pgr_cod->EditAttrs = array();

		// pgr_nom
		$programa->pgr_nom->CellCssStyle = ""; $programa->pgr_nom->CellCssClass = "";
		$programa->pgr_nom->CellAttrs = array(); $programa->pgr_nom->ViewAttrs = array(); $programa->pgr_nom->EditAttrs = array();
		if ($programa->RowType == EW_ROWTYPE_VIEW) { // View row

			// pgr_cod
			$programa->pgr_cod->ViewValue = $programa->pgr_cod->CurrentValue;
			$programa->pgr_cod->CssStyle = "";
			$programa->pgr_cod->CssClass = "";
			$programa->pgr_cod->ViewCustomAttributes = "";

			// pgr_nom
			$programa->pgr_nom->ViewValue = $programa->pgr_nom->CurrentValue;
			$programa->pgr_nom->CssStyle = "";
			$programa->pgr_nom->CssClass = "";
			$programa->pgr_nom->ViewCustomAttributes = "";

			// pgr_cod
			$programa->pgr_cod->HrefValue = "";
			$programa->pgr_cod->TooltipValue = "";

			// pgr_nom
			$programa->pgr_nom->HrefValue = "";
			$programa->pgr_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($programa->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$programa->Row_Rendered();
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
