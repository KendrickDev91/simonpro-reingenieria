<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "listaactividadinfo.php" ?>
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
$listaactividad_delete = new clistaactividad_delete();
$Page =& $listaactividad_delete;

// Page init
$listaactividad_delete->Page_Init();

// Page main
$listaactividad_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var listaactividad_delete = new ew_Page("listaactividad_delete");

// page properties
listaactividad_delete.PageID = "delete"; // page ID
listaactividad_delete.FormID = "flistaactividaddelete"; // form ID
var EW_PAGE_ID = listaactividad_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
listaactividad_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
listaactividad_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
listaactividad_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $listaactividad_delete->LoadRecordset())
	$listaactividad_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($listaactividad_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$listaactividad_delete->Page_Terminate("listaactividadlist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $listaactividad->TableCaption() ?><br><br>
<a href="<?php echo $listaactividad->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$listaactividad_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="listaactividad">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($listaactividad_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $listaactividad->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $listaactividad->lac_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $listaactividad->lac_nom->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$listaactividad_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$listaactividad_delete->lRecCnt++;

	// Set row properties
	$listaactividad->CssClass = "";
	$listaactividad->CssStyle = "";
	$listaactividad->RowAttrs = array();
	$listaactividad->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$listaactividad_delete->LoadRowValues($rs);

	// Render row
	$listaactividad_delete->RenderRow();
?>
	<tr<?php echo $listaactividad->RowAttributes() ?>>
		<td<?php echo $listaactividad->lac_cod->CellAttributes() ?>>
<div<?php echo $listaactividad->lac_cod->ViewAttributes() ?>><?php echo $listaactividad->lac_cod->ListViewValue() ?></div></td>
		<td<?php echo $listaactividad->lac_nom->CellAttributes() ?>>
<div<?php echo $listaactividad->lac_nom->ViewAttributes() ?>><?php echo $listaactividad->lac_nom->ListViewValue() ?></div></td>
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
$listaactividad_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class clistaactividad_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'listaactividad';

	// Page object name
	var $PageObjName = 'listaactividad_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $listaactividad;
		if ($listaactividad->UseTokenInUrl) $PageUrl .= "t=" . $listaactividad->TableVar . "&"; // Add page token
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
		global $objForm, $listaactividad;
		if ($listaactividad->UseTokenInUrl) {
			if ($objForm)
				return ($listaactividad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($listaactividad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function clistaactividad_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (listaactividad)
		$GLOBALS["listaactividad"] = new clistaactividad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'listaactividad', TRUE);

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
		global $listaactividad;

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
		global $Language, $listaactividad;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["lac_cod"] <> "") {
			$listaactividad->lac_cod->setQueryStringValue($_GET["lac_cod"]);
			if (!is_numeric($listaactividad->lac_cod->QueryStringValue))
				$this->Page_Terminate("listaactividadlist.php"); // Prevent SQL injection, exit
			$sKey .= $listaactividad->lac_cod->QueryStringValue;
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
			$this->Page_Terminate("listaactividadlist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("listaactividadlist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`lac_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in listaactividad class, listaactividadinfo.php

		$listaactividad->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$listaactividad->CurrentAction = $_POST["a_delete"];
		} else {
			$listaactividad->CurrentAction = "I"; // Display record
		}
		switch ($listaactividad->CurrentAction) {
			case "D": // Delete
				$listaactividad->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($listaactividad->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $listaactividad;
		$DeleteRows = TRUE;
		$sWrkFilter = $listaactividad->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in listaactividad class, listaactividadinfo.php

		$listaactividad->CurrentFilter = $sWrkFilter;
		$sSql = $listaactividad->SQL();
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
				$DeleteRows = $listaactividad->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['lac_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($listaactividad->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($listaactividad->CancelMessage <> "") {
				$this->setMessage($listaactividad->CancelMessage);
				$listaactividad->CancelMessage = "";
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
				$listaactividad->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $listaactividad;

		// Call Recordset Selecting event
		$listaactividad->Recordset_Selecting($listaactividad->CurrentFilter);

		// Load List page SQL
		$sSql = $listaactividad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$listaactividad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $listaactividad;
		$sFilter = $listaactividad->KeyFilter();

		// Call Row Selecting event
		$listaactividad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$listaactividad->CurrentFilter = $sFilter;
		$sSql = $listaactividad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$listaactividad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $listaactividad;
		$listaactividad->lac_cod->setDbValue($rs->fields('lac_cod'));
		$listaactividad->lac_nom->setDbValue($rs->fields('lac_nom'));
		$listaactividad->lac_des->setDbValue($rs->fields('lac_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $listaactividad;

		// Initialize URLs
		// Call Row_Rendering event

		$listaactividad->Row_Rendering();

		// Common render codes for all row types
		// lac_cod

		$listaactividad->lac_cod->CellCssStyle = ""; $listaactividad->lac_cod->CellCssClass = "";
		$listaactividad->lac_cod->CellAttrs = array(); $listaactividad->lac_cod->ViewAttrs = array(); $listaactividad->lac_cod->EditAttrs = array();

		// lac_nom
		$listaactividad->lac_nom->CellCssStyle = ""; $listaactividad->lac_nom->CellCssClass = "";
		$listaactividad->lac_nom->CellAttrs = array(); $listaactividad->lac_nom->ViewAttrs = array(); $listaactividad->lac_nom->EditAttrs = array();
		if ($listaactividad->RowType == EW_ROWTYPE_VIEW) { // View row

			// lac_cod
			$listaactividad->lac_cod->ViewValue = $listaactividad->lac_cod->CurrentValue;
			$listaactividad->lac_cod->CssStyle = "";
			$listaactividad->lac_cod->CssClass = "";
			$listaactividad->lac_cod->ViewCustomAttributes = "";

			// lac_nom
			$listaactividad->lac_nom->ViewValue = $listaactividad->lac_nom->CurrentValue;
			$listaactividad->lac_nom->CssStyle = "";
			$listaactividad->lac_nom->CssClass = "";
			$listaactividad->lac_nom->ViewCustomAttributes = "";

			// lac_cod
			$listaactividad->lac_cod->HrefValue = "";
			$listaactividad->lac_cod->TooltipValue = "";

			// lac_nom
			$listaactividad->lac_nom->HrefValue = "";
			$listaactividad->lac_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($listaactividad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$listaactividad->Row_Rendered();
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
